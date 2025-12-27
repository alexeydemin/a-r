<?php

namespace app\widgets\HistoryList\handlers;

/**
 * Configuration for handler registration.
 *
 * Allows handlers to be registered via config without modifying code.
 * Supports both class names (for DI) and instances.
 *
 * Usage in Yii config:
 * 'container' => [
 *     'definitions' => [
 *         HistoryEventRegistry::class => [
 *             'class' => HistoryEventRegistry::class,
 *             'handlers' => HandlerConfig::getDefaultHandlers(),
 *         ],
 *     ],
 * ]
 */
final class HandlerConfig
{
    /**
     * Get default handler classes in priority order.
     * First matching handler wins.
     *
     * @return string[]
     */
    public static function getDefaultHandlers(): array
    {
        return [
            TaskEventHandler::class,
            SmsEventHandler::class,
            CallEventHandler::class,
            FaxEventHandler::class,
            CustomerStatusChangeHandler::class,
        ];
    }

    /**
     * Get handler class for specific event types.
     * Useful for direct handler lookup without iteration.
     *
     * @return array<string, string> Event type => Handler class
     */
    public static function getEventHandlerMap(): array
    {
        return [
            // Task events
            'created_task' => TaskEventHandler::class,
            'updated_task' => TaskEventHandler::class,
            'completed_task' => TaskEventHandler::class,

            // SMS events
            'incoming_sms' => SmsEventHandler::class,
            'outgoing_sms' => SmsEventHandler::class,

            // Call events
            'incoming_call' => CallEventHandler::class,
            'outgoing_call' => CallEventHandler::class,

            // Fax events
            'incoming_fax' => FaxEventHandler::class,
            'outgoing_fax' => FaxEventHandler::class,

            // Customer status events
            'customer_change_type' => CustomerStatusChangeHandler::class,
            'customer_change_quality' => CustomerStatusChangeHandler::class,
        ];
    }
}

