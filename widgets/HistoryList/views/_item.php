<?php
/**
 * Unified history item view.
 * Uses Strategy pattern via HistoryEventRegistry to render different event types.
 *
 * Template selection is delegated to handlers via getViewTemplate().
 * This eliminates the need for conditionals in views.
 *
 * @var $model \app\models\History
 * @var $registry \app\widgets\HistoryList\handlers\HistoryEventRegistry
 */

$viewData = $registry->getViewData($model);
$template = $registry->getViewTemplate($model);

echo $this->render($template, array_merge($viewData, ['model' => $model]));
