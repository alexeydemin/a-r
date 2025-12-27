<?php

namespace app\widgets\HistoryList\handlers;

use app\models\Call;
use app\models\History;

/**
 * Handler for Call-related events: incoming and outgoing calls.
 */
class CallEventHandler extends AbstractHistoryEventHandler
{
    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return [
            History::EVENT_INCOMING_CALL,
            History::EVENT_OUTGOING_CALL,
        ];
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        /** @var Call $call */
        $call = $model->call;
        $answered = $call && $call->status == Call::STATUS_ANSWERED;

        $body = $this->buildBody($call);
        $iconClass = $answered ? 'md-phone bg-green' : 'md-phone-missed bg-red';
        $footer = isset($call->applicant) ? "Called <span>{$call->applicant->name}</span>" : null;

        return $this->buildViewData(
            $model,
            $body,
            $iconClass,
            [
                'footer' => $footer,
                'content' => $call->comment ?? '',
                'iconIncome' => $answered && $call->direction == Call::DIRECTION_INCOMING,
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function getExportData(History $model): array
    {
        $call = $model->call;
        $message = $call ? $call->totalStatusText : 'Deleted';

        return $this->buildExportData($model, $message);
    }

    /**
     * Build body text for call event.
     *
     * @param Call|null $call
     * @return string
     */
    private function buildBody(?Call $call): string
    {
        if (!$call) {
            return '<i>Deleted</i>';
        }

        $body = $call->totalStatusText;
        $disposition = $call->getTotalDisposition(false);

        if ($disposition) {
            $body .= " <span class='text-grey'>" . $disposition . "</span>";
        }

        return $body;
    }
}

