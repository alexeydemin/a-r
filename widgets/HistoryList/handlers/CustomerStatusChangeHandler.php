<?php

namespace app\widgets\HistoryList\handlers;

use app\models\Customer;
use app\models\History;
use app\widgets\HistoryList\enums\HistoryEventType;

/**
 * Handler for Customer status change events: type and quality changes.
 */
class CustomerStatusChangeHandler extends AbstractHistoryEventHandler
{
    /**
     * View template for status change events.
     */
    protected const STATUS_CHANGE_TEMPLATE = '_item_statuses_change';

    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return HistoryEventType::customerStatusEvents();
    }

    /**
     * @inheritdoc
     */
    public function getViewTemplate(History $model): string
    {
        return self::STATUS_CHANGE_TEMPLATE;
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        $isTypeChange = $model->event === HistoryEventType::CUSTOMER_TYPE_CHANGE;
        $attribute = $isTypeChange ? 'type' : 'quality';

        $oldValue = $this->getDisplayValue($model, $attribute, 'old');
        $newValue = $this->getDisplayValue($model, $attribute, 'new');

        $body = $this->buildStatusChangeBody($model->eventText, $oldValue, $newValue);

        return $this->buildViewData(
            $model,
            $body,
            'fa-exchange bg-aqua',
            [
                'isStatusChange' => true,
                'oldValue' => $oldValue,
                'newValue' => $newValue,
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function getExportData(History $model): array
    {
        $isTypeChange = $model->event === HistoryEventType::CUSTOMER_TYPE_CHANGE;
        $attribute = $isTypeChange ? 'type' : 'quality';

        $oldValue = $this->getDisplayValue($model, $attribute, 'old');
        $newValue = $this->getDisplayValue($model, $attribute, 'new');

        $message = sprintf(
            '%s %s to %s',
            $model->eventText,
            $oldValue ?? 'not set',
            $newValue ?? 'not set'
        );

        return $this->buildExportData($model, $message);
    }

    /**
     * Get display value for type or quality attribute.
     *
     * @param History $model
     * @param string $attribute 'type' or 'quality'
     * @param string $which 'old' or 'new'
     * @return string|null
     */
    private function getDisplayValue(History $model, string $attribute, string $which): ?string
    {
        $method = $which === 'old' ? 'getDetailOldValue' : 'getDetailNewValue';
        $value = $model->$method($attribute);

        if ($value === null) {
            return null;
        }

        return $attribute === 'type'
            ? Customer::getTypeTextByType($value)
            : Customer::getQualityTextByQuality($value);
    }

    /**
     * Build HTML for status change display.
     *
     * @param string $eventText
     * @param string|null $oldValue
     * @param string|null $newValue
     * @return string
     */
    private function buildStatusChangeBody(string $eventText, ?string $oldValue, ?string $newValue): string
    {
        $old = $oldValue ?? '<i>not set</i>';
        $new = $newValue ?? '<i>not set</i>';

        return sprintf(
            '%s <span class="badge badge-pill badge-warning">%s</span> &#8594; <span class="badge badge-pill badge-success">%s</span>',
            $eventText,
            $old,
            $new
        );
    }
}

