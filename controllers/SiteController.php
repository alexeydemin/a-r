<?php

namespace app\controllers;

use app\models\History;
use app\models\search\HistorySearch;
use app\services\CsvExportService;
use app\widgets\HistoryList\helpers\HistoryListHelper;
use Yii;
use yii\web\Controller;

class SiteController extends Controller
{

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
     * @param string $exportType
     */
    public function actionExport($exportType)
    {
        $model = new HistorySearch();
        $query = $model->getExportQuery(Yii::$app->request->queryParams);

        $columns = [
            [
                'attribute' => 'ins_ts',
                'label' => Yii::t('app', 'Date'),
                'format' => 'datetime'
            ],
            [
                'label' => Yii::t('app', 'User'),
                'value' => function (History $model) {
                    return isset($model->user) ? $model->user->username : Yii::t('app', 'System');
                }
            ],
            [
                'label' => Yii::t('app', 'Type'),
                'value' => function (History $model) {
                    return $model->object;
                }
            ],
            [
                'label' => Yii::t('app', 'Event'),
                'value' => function (History $model) {
                    return $model->eventText;
                }
            ],
            [
                'label' => Yii::t('app', 'Message'),
                'value' => function (History $model) {
                    return strip_tags(HistoryListHelper::getBodyByModel($model));
                }
            ]
        ];

        $service = new CsvExportService($query, $columns, 'history-' . time());
        $service->export();

        Yii::$app->end();
    }
}
