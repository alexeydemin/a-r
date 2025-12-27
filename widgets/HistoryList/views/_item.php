<?php
/**
 * Unified history item view.
 * Uses Strategy pattern via HistoryEventRegistry to render different event types.
 *
 * @var $model \app\models\History
 * @var $registry \app\widgets\HistoryList\handlers\HistoryEventRegistry
 */

$viewData = $registry->getViewData($model);

// Status change events have special rendering
if (!empty($viewData['isStatusChange'])) {
    echo $this->render('_item_statuses_change', [
        'model' => $model,
        'oldValue' => $viewData['oldValue'] ?? null,
        'newValue' => $viewData['newValue'] ?? null,
    ]);
} else {
    echo $this->render('_item_common', $viewData);
}
