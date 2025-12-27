<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;
use yii\helpers\Html;
use Yii;

/**
 * Handler for Fax-related events: incoming and outgoing faxes.
 */
class FaxEventHandler extends AbstractHistoryEventHandler
{
    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return [
            History::EVENT_INCOMING_FAX,
            History::EVENT_OUTGOING_FAX,
        ];
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        $fax = $model->fax;

        $body = $model->eventText;
        if (isset($fax->document)) {
            $body .= ' - ' . Html::a(
                Yii::t('app', 'view document'),
                $fax->document->getViewUrl(),
                ['target' => '_blank', 'data-pjax' => 0]
            );
        }

        $footer = Yii::t('app', '{type} was sent to {group}', [
            'type' => $fax ? $fax->getTypeText() : 'Fax',
            'group' => isset($fax->creditorGroup)
                ? Html::a($fax->creditorGroup->name, ['creditors/groups'], ['data-pjax' => 0])
                : '',
        ]);

        return $this->buildViewData(
            $model,
            $body,
            'fa-fax bg-green',
            ['footer' => $footer]
        );
    }

    /**
     * @inheritdoc
     */
    public function getExportData(History $model): array
    {
        return $this->buildExportData($model, $model->eventText);
    }
}

