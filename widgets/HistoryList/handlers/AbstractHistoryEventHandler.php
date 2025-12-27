<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;
use Yii;

/**
 * Base class for history event handlers.
 * Provides common functionality for all handlers.
 */
abstract class AbstractHistoryEventHandler implements HistoryEventHandlerInterface
{
    /**
     * Default view template.
     */
    protected const DEFAULT_TEMPLATE = '_item_common';

    /**
     * List of events this handler supports.
     * Override in child classes.
     *
     * @return array
     */
    abstract protected function getSupportedEvents(): array;

    /**
     * @inheritdoc
     */
    public function supports(History $model): bool
    {
        return in_array($model->event, $this->getSupportedEvents(), true);
    }

    /**
     * @inheritdoc
     */
    public function getViewTemplate(History $model): string
    {
        return static::DEFAULT_TEMPLATE;
    }

    /**
     * Get username from history model.
     *
     * @param History $model
     * @return string
     */
    protected function getUsername(History $model): string
    {
        return $model->user->username ?? Yii::t('app', 'System');
    }

    /**
     * Safely get related object property with fallback.
     *
     * @param object|null $object
     * @param string $property
     * @param mixed $default
     * @return mixed
     */
    protected function safeGet(?object $object, string $property, $default = null)
    {
        return $object->{$property} ?? $default;
    }

    /**
     * Format deleted/missing object placeholder.
     *
     * @return string
     */
    protected function deletedPlaceholder(): string
    {
        return '<i>' . Yii::t('app', 'Deleted') . '</i>';
    }

    /**
     * Build standard view data array.
     *
     * @param History $model
     * @param string $body
     * @param string $iconClass
     * @param array $extra Additional parameters
     * @return array
     */
    protected function buildViewData(
        History $model,
        string $body,
        string $iconClass,
        array $extra = []
    ): array {
        return array_merge([
            'user' => $model->user,
            'body' => $body,
            'iconClass' => $iconClass,
            'footerDatetime' => $model->ins_ts,
            'footer' => null,
            'content' => null,
            'iconIncome' => false,
        ], $extra);
    }

    /**
     * Build standard export data array.
     *
     * @param History $model
     * @param string $message
     * @return array
     */
    protected function buildExportData(History $model, string $message): array
    {
        return [
            'date' => $model->ins_ts ?? '',
            'user' => $this->getUsername($model),
            'type' => $model->object ?? '',
            'event' => $model->eventText ?? '',
            'message' => strip_tags($message),
        ];
    }
}

