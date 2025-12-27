<?php
/**
 * Example configuration for History module.
 *
 * This file demonstrates how to configure the history system via Yii DI container.
 * Copy relevant parts to your config/web.php or config/common.php.
 */

use app\widgets\HistoryList\handlers\HandlerConfig;
use app\widgets\HistoryList\handlers\HistoryEventRegistry;
use app\widgets\HistoryList\services\HistoryExportService;
use app\widgets\HistoryList\services\HttpCsvWriter;

return [
    // ...existing config...

    'container' => [
        'definitions' => [
            /**
             * Configure HistoryEventRegistry with DI.
             * You can customize handlers list here.
             */
            HistoryEventRegistry::class => [
                'class' => HistoryEventRegistry::class,
                // Option 1: Use default handlers (auto-registered)
                // 'useDefaultHandlers' => true,

                // Option 2: Specify custom handlers
                // 'handlers' => HandlerConfig::getDefaultHandlers(),

                // Option 3: Add custom handlers via setHandlers
                // 'handlers' => array_merge(
                //     HandlerConfig::getDefaultHandlers(),
                //     [MyCustomHandler::class]
                // ),
            ],

            /**
             * Configure export service.
             */
            HistoryExportService::class => [
                'class' => HistoryExportService::class,
                // Batch size for streaming export
                '__construct()' => [
                    'batchSize' => 1000,
                ],
            ],
        ],

        'singletons' => [
            /**
             * Registry can be a singleton for performance.
             */
            // HistoryEventRegistry::class => HistoryEventRegistry::class,
        ],
    ],
];

