<?php

namespace app\widgets\HistoryList\helpers;

use app\models\History;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;

/**
 * @deprecated since refactoring. Use HistoryEventRegistry instead.
 * This class is kept for backward compatibility only.
 *
 * @see HistoryEventRegistry
 */
class HistoryListHelper
{
    /**
     * @var HistoryEventRegistry|null
     */
    private static $registry;

    /**
     * Get body text for history model.
     *
     * @deprecated Use HistoryEventRegistry::getViewData() instead
     * @param History $model
     * @return string
     */
    public static function getBodyByModel(History $model)
    {
        @trigger_error(
            'HistoryListHelper::getBodyByModel() is deprecated. Use HistoryEventRegistry instead.',
            E_USER_DEPRECATED
        );

        if (self::$registry === null) {
            self::$registry = new HistoryEventRegistry();
        }

        $viewData = self::$registry->getViewData($model);
        return $viewData['body'] ?? $model->eventText;
    }
}