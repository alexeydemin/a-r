<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;

/**
 * Handler for Task-related events: created, updated, completed.
 */
class TaskEventHandler extends AbstractHistoryEventHandler
{
    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return [
            History::EVENT_CREATED_TASK,
            History::EVENT_UPDATED_TASK,
            History::EVENT_COMPLETED_TASK,
        ];
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        $task = $model->task;
        $body = $model->eventText . ': ' . ($task->title ?? '');
        $footer = isset($task->customerCreditor->name)
            ? 'Creditor: ' . $task->customerCreditor->name
            : '';

        return $this->buildViewData(
            $model,
            $body,
            'fa-check-square bg-yellow',
            ['footer' => $footer]
        );
    }

    /**
     * @inheritdoc
     */
    public function getExportData(History $model): array
    {
        $task = $model->task;
        $message = $model->eventText . ': ' . ($task->title ?? '');

        return $this->buildExportData($model, $message);
    }
}

