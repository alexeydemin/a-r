<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;
use yii\base\Component;

/**
 * Registry for history event handlers.
 * Implements Factory pattern to find appropriate handler for each event.
 *
 * Usage:
 *   $registry = new HistoryEventRegistry();
 *   $handler = $registry->getHandler($historyModel);
 *   $viewData = $handler->getViewData($historyModel);
 */
class HistoryEventRegistry extends Component
{
    /**
     * @var HistoryEventHandlerInterface[]
     */
    private array $handlers = [];

    /**
     * @var HistoryEventHandlerInterface
     */
    private HistoryEventHandlerInterface $defaultHandler;

    /**
     * Initialize registry with default handlers.
     */
    public function init(): void
    {
        parent::init();

        $this->defaultHandler = new DefaultEventHandler();

        // Register all handlers in priority order
        $this->registerHandler(new TaskEventHandler());
        $this->registerHandler(new SmsEventHandler());
        $this->registerHandler(new CallEventHandler());
        $this->registerHandler(new FaxEventHandler());
        $this->registerHandler(new CustomerStatusChangeHandler());
    }

    /**
     * Register a new handler.
     *
     * @param HistoryEventHandlerInterface $handler
     * @return self
     */
    public function registerHandler(HistoryEventHandlerInterface $handler): self
    {
        $this->handlers[] = $handler;
        return $this;
    }

    /**
     * Find appropriate handler for the given history model.
     *
     * @param History $model
     * @return HistoryEventHandlerInterface
     */
    public function getHandler(History $model): HistoryEventHandlerInterface
    {
        foreach ($this->handlers as $handler) {
            if ($handler->supports($model)) {
                return $handler;
            }
        }

        return $this->defaultHandler;
    }

    /**
     * Get view data for history model using appropriate handler.
     *
     * @param History $model
     * @return array
     */
    public function getViewData(History $model): array
    {
        return $this->getHandler($model)->getViewData($model);
    }

    /**
     * Get export data for history model using appropriate handler.
     *
     * @param History $model
     * @return array
     */
    public function getExportData(History $model): array
    {
        return $this->getHandler($model)->getExportData($model);
    }
}

