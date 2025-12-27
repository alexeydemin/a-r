<?php

namespace app\controllers;

use app\models\History;
use app\models\search\HistorySearch;
use app\widgets\Export\Export;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;
use app\widgets\HistoryList\services\HistoryExportService;
use Yii;
use yii\web\Controller;

class SiteController extends Controller
{
    /**
     * Maximum records for non-streaming export (Excel/PDF).
     * Larger datasets should use CSV streaming.
     */
    private const STREAMING_THRESHOLD = 10000;

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Export history data.
     * Uses streaming for CSV (handles large data), kartik for Excel/PDF (limited).
     *
     * @param string $exportType
     * @return string|void
     */
    public function actionExport($exportType)
    {
        $model = new HistorySearch();
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        // For CSV, use streaming export for large data support
        if ($exportType === Export::FORMAT_CSV) {
            return $this->streamingCsvExport($dataProvider->query);
        }

        // For other formats, use kartik with record limit
        $dataProvider->pagination = false;
        $totalCount = $dataProvider->getTotalCount();

        if ($totalCount > self::STREAMING_THRESHOLD) {
            Yii::$app->session->setFlash(
                'warning',
                Yii::t('app', 'Dataset too large ({count} records). Please use CSV export or apply filters.', [
                    'count' => $totalCount
                ])
            );
            return $this->redirect(['site/index']);
        }

        return $this->render('export', [
            'dataProvider' => $dataProvider,
            'exportType' => $exportType,
            'model' => $model
        ]);
    }

    /**
     * Stream CSV export for large datasets.
     *
     * @param \yii\db\ActiveQuery $query
     * @return void
     */
    private function streamingCsvExport($query)
    {
        $registry = new HistoryEventRegistry();
        $service = new HistoryExportService($registry);

        $filename = 'history-' . date('Y-m-d-His') . '.csv';

        // Eager load relations for performance
        $query->with(['customer', 'user', 'sms', 'task', 'call', 'fax']);

        $service->exportToCsv($query, $filename);

        Yii::$app->end();
    }
}
