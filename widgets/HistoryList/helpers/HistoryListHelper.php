<?php

namespace app\widgets\HistoryList\helpers;

use app\models\Call;
use app\models\Customer;
use app\models\History;
use yii\helpers\Html;

class HistoryListHelper
{
    public static function getBodyByModel(History $model)
    {
        switch ($model->event) {
            case History::EVENT_CREATED_TASK:
            case History::EVENT_COMPLETED_TASK:
            case History::EVENT_UPDATED_TASK:
                $task = $model->task;
                return $model->eventText . ": " . ($task ? Html::encode($task->title) : '');
            case History::EVENT_INCOMING_SMS:
            case History::EVENT_OUTGOING_SMS:
                $sms = $model->sms;
                return $sms && $sms->message ? Html::encode($sms->message) : '';
            case History::EVENT_OUTGOING_FAX:
            case History::EVENT_INCOMING_FAX:
                return $model->eventText;
            case History::EVENT_CUSTOMER_CHANGE_TYPE:
                return "$model->eventText " .
                    (Customer::getTypeTextByType($model->getDetailOldValue('type')) ?? "not set") . ' to ' .
                    (Customer::getTypeTextByType($model->getDetailNewValue('type')) ?? "not set");
            case History::EVENT_CUSTOMER_CHANGE_QUALITY:
                return "$model->eventText " .
                    (Customer::getQualityTextByQuality($model->getDetailOldValue('quality')) ?? "not set") . ' to ' .
                    (Customer::getQualityTextByQuality($model->getDetailNewValue('quality')) ?? "not set");
            case History::EVENT_INCOMING_CALL:
            case History::EVENT_OUTGOING_CALL:
                /** @var Call $call */
                $call = $model->call;
                if (!$call) {
                    return '<i>Deleted</i>';
                }
                $disposition = $call->getTotalDisposition(false);
                return $call->totalStatusText . ($disposition ? " <span class='text-grey'>" . Html::encode($disposition) . "</span>" : "");
            default:
                return $model->eventText;
        }
    }
}