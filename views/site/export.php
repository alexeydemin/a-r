<?php

/**
 * Export view for non-streaming formats (Excel, PDF).
 * For CSV, streaming is used directly in controller.
 *
 * @var $this yii\web\View
 * @var $model \app\models\History
 * @var $dataProvider yii\data\ActiveDataProvider
 * @var $exportType string
 */

use app\models\History;
use app\widgets\Export\Export;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;

$filename = 'history-' . date('Y-m-d-His');
$registry = new HistoryEventRegistry();

// Note: For large datasets, CSV streaming is recommended (handled in controller)
ini_set('max_execution_time', 0);
?>

<?= Export::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        [
            'attribute' => 'ins_ts',
            'label' => Yii::t('app', 'Date'),
            'format' => 'datetime'
        ],
        [
            'label' => Yii::t('app', 'User'),
            'value' => function (History $model) use ($registry) {
                $data = $registry->getExportData($model);
                return $data['user'];
            }
        ],
        [
            'label' => Yii::t('app', 'Type'),
            'value' => function (History $model) use ($registry) {
                $data = $registry->getExportData($model);
                return $data['type'];
            }
        ],
        [
            'label' => Yii::t('app', 'Event'),
            'value' => function (History $model) use ($registry) {
                $data = $registry->getExportData($model);
                return $data['event'];
            }
        ],
        [
            'label' => Yii::t('app', 'Message'),
            'value' => function (History $model) use ($registry) {
                $data = $registry->getExportData($model);
                return $data['message'];
            }
        ]
    ],
    'exportType' => $exportType,
    'batchSize' => 2000,
    'filename' => $filename
]); ?>
