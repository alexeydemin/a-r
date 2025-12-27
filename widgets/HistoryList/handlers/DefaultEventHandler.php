 <?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;

/**
 * Fallback handler for unknown event types.
 * Ensures all events can be rendered even if no specific handler exists.
 */
class DefaultEventHandler extends AbstractHistoryEventHandler
{
    /**
     * @inheritdoc
     */
    protected function getSupportedEvents(): array
    {
        return []; // Supports nothing explicitly, used as fallback
    }

    /**
     * Default handler supports any event as fallback.
     *
     * @inheritdoc
     */
    public function supports(History $model): bool
    {
        return true; // Always matches as last resort
    }

    /**
     * @inheritdoc
     */
    public function getViewTemplate(History $model): string
    {
        return self::DEFAULT_TEMPLATE;
    }

    /**
     * @inheritdoc
     */
    public function getViewData(History $model): array
    {
        return $this->buildViewData(
            $model,
            $model->eventText,
            'fa-gear bg-purple-light',
            ['bodyDatetime' => $model->ins_ts]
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

