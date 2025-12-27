<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;
use yii\base\Component;
use Yii;

/**
 * Registry for history event handlers.
 * Implements Factory pattern to find appropriate handler for each event.
 *
 * Supports three modes of handler registration:
 * 1. Default handlers (auto-registered on init)
 * 2. Via constructor (DI container configuration)
 * 3. Manual registration via registerHandler()
 *
 * Usage:
 *   $registry = new HistoryEventRegistry();
 *   $handler = $registry->getHandler($historyModel);
 *   $viewData = $handler->getViewData($historyModel);
 *
 * DI Configuration:
 *   'container' => [
 *       'definitions' => [
 *           HistoryEventRegistry::class => [
 *               'handlers' => [TaskEventHandler::class, SmsEventHandler::class],
 *           ],
 *       ],
 *   ]
 */
class HistoryEventRegistry extends Component
{
    /**
     * @var HistoryEventHandlerInterface[]
     */
    private $handlers = [];

    /**
     * @var HistoryEventHandlerInterface
     */
    private $defaultHandler;

    /**
     * @var array<string, HistoryEventHandlerInterface> Cache: event => handler
     */
    private $handlerCache = [];

    /**
     * @var bool Whether to use default handlers
     */
    public $useDefaultHandlers = true;

    /**
     * Initialize registry with default handlers.
     */
    public function init(): void
    {
        parent::init();

        $this->defaultHandler = new DefaultEventHandler();

        if ($this->useDefaultHandlers && empty($this->handlers)) {
            $this->registerDefaultHandlers();
        }
    }

    /**
     * Set handlers from configuration (for DI).
     * Accepts class names or instances.
     *
     * @param array $handlers
     */
    public function setHandlers(array $handlers): void
    {
        $this->handlers = [];
        $this->handlerCache = [];

        foreach ($handlers as $handler) {
            if (is_string($handler)) {
                // Class name - create instance (or use DI container)
                $handler = $this->createHandler($handler);
            }
            $this->handlers[] = $handler;
        }
    }

    /**
     * Create handler instance.
     * Uses Yii DI container if available.
     *
     * @param string $className
     * @return HistoryEventHandlerInterface
     */
    private function createHandler(string $className): HistoryEventHandlerInterface
    {
        if (class_exists('Yii') && Yii::$container !== null) {
            return Yii::$container->get($className);
        }

        return new $className();
    }

    /**
     * Register default handlers from configuration.
     */
    private function registerDefaultHandlers(): void
    {
        foreach (HandlerConfig::getDefaultHandlers() as $handlerClass) {
            $this->registerHandler($this->createHandler($handlerClass));
        }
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
        $this->handlerCache = []; // Invalidate cache
        return $this;
    }

    /**
     * Find appropriate handler for the given history model.
     * Uses caching for performance.
     *
     * @param History $model
     * @return HistoryEventHandlerInterface
     */
    public function getHandler(History $model): HistoryEventHandlerInterface
    {
        $event = $model->event;

        // Check cache first
        if (isset($this->handlerCache[$event])) {
            return $this->handlerCache[$event];
        }

        // Find matching handler
        foreach ($this->handlers as $handler) {
            if ($handler->supports($model)) {
                $this->handlerCache[$event] = $handler;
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

    /**
     * Get view template for history model using appropriate handler.
     *
     * @param History $model
     * @return string
     */
    public function getViewTemplate(History $model): string
    {
        return $this->getHandler($model)->getViewTemplate($model);
    }

    /**
     * Get all registered handlers.
     *
     * @return HistoryEventHandlerInterface[]
     */
    public function getHandlers(): array
    {
        return $this->handlers;
    }
}

