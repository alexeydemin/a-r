<?php

namespace app\widgets\HistoryList\handlers;

use app\models\History;

/**
 * Interface for handling different history event types.
 * Each handler is responsible for a specific group of events.
 */
interface HistoryEventHandlerInterface
{
    /**
     * Check if this handler supports the given history event.
     *
     * @param History $model
     * @return bool
     */
    public function supports(History $model): bool;

    /**
     * Get data needed to render the history item in the view.
     *
     * @param History $model
     * @return array Contains: body, footer, iconClass, footerDatetime, etc.
     */
    public function getViewData(History $model): array;

    /**
     * Get the view template name for rendering this event.
     * Allows handlers to specify custom templates.
     *
     * @param History $model
     * @return string Template name (e.g., '_item_common', '_item_statuses_change')
     */
    public function getViewTemplate(History $model): string;

    /**
     * Get data for export (plain text, no HTML).
     *
     * @param History $model
     * @return array Contains: message, type, event
     */
    public function getExportData(History $model): array;
}

