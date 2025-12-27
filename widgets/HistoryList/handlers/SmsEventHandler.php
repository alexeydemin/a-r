<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;
use app\models\Sms;
use Yii;

/**
 * Handler for SMS-related events: incoming and outgoing messages.
 */
class SmsEventHandler extends AbstractHistoryEventHandler
{
    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return [
            History::EVENT_INCOMING_SMS,
            History::EVENT_OUTGOING_SMS,
        ];
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        $sms = $model->sms;
        $isIncoming = $sms->direction == Sms::DIRECTION_INCOMING;

        $footer = $isIncoming
            ? Yii::t('app', 'Incoming message from {number}', ['number' => $sms->phone_from ?? ''])
            : Yii::t('app', 'Sent message to {number}', ['number' => $sms->phone_to ?? '']);

        return $this->buildViewData(
            $model,
            $sms->message ?? '',
            'icon-sms bg-dark-blue',
            [
                'footer' => $footer,
                'iconIncome' => $isIncoming,
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function getExportData(History $model): array
    {
        $sms = $model->sms;
        return $this->buildExportData($model, $sms->message ?? '');
    }
}

