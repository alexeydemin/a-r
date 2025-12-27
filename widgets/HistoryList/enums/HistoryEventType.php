<?php

namespace app\widgets\HistoryList\enums;

use Yii;

/**
 * Enum for history event types.
 * Provides type-safe event definitions and grouping.
 *
 * Benefits:
 * - IDE autocomplete
 * - Type safety (no magic strings)
 * - Grouped by domain (Task, SMS, Call, etc.)
 * - Easy to add new types
 */
final class HistoryEventType
{
    // Task events
    public const TASK_CREATED = 'created_task';
    public const TASK_UPDATED = 'updated_task';
    public const TASK_COMPLETED = 'completed_task';

    // SMS events
    public const SMS_INCOMING = 'incoming_sms';
    public const SMS_OUTGOING = 'outgoing_sms';

    // Call events
    public const CALL_INCOMING = 'incoming_call';
    public const CALL_OUTGOING = 'outgoing_call';

    // Fax events
    public const FAX_INCOMING = 'incoming_fax';
    public const FAX_OUTGOING = 'outgoing_fax';

    // Customer status events
    public const CUSTOMER_TYPE_CHANGE = 'customer_change_type';
    public const CUSTOMER_QUALITY_CHANGE = 'customer_change_quality';

    /**
     * Get all task-related events.
     */
    public static function taskEvents(): array
    {
        return [
            self::TASK_CREATED,
            self::TASK_UPDATED,
            self::TASK_COMPLETED,
        ];
    }

    /**
     * Get all SMS-related events.
     */
    public static function smsEvents(): array
    {
        return [
            self::SMS_INCOMING,
            self::SMS_OUTGOING,
        ];
    }

    /**
     * Get all call-related events.
     */
    public static function callEvents(): array
    {
        return [
            self::CALL_INCOMING,
            self::CALL_OUTGOING,
        ];
    }

    /**
     * Get all fax-related events.
     */
    public static function faxEvents(): array
    {
        return [
            self::FAX_INCOMING,
            self::FAX_OUTGOING,
        ];
    }

    /**
     * Get all customer status change events.
     */
    public static function customerStatusEvents(): array
    {
        return [
            self::CUSTOMER_TYPE_CHANGE,
            self::CUSTOMER_QUALITY_CHANGE,
        ];
    }

    /**
     * Get all known event types.
     */
    public static function all(): array
    {
        return array_merge(
            self::taskEvents(),
            self::smsEvents(),
            self::callEvents(),
            self::faxEvents(),
            self::customerStatusEvents()
        );
    }

    /**
     * Get human-readable labels for all events.
     */
    public static function labels(): array
    {
        return [
            self::TASK_CREATED => Yii::t('app', 'Task created'),
            self::TASK_UPDATED => Yii::t('app', 'Task updated'),
            self::TASK_COMPLETED => Yii::t('app', 'Task completed'),

            self::SMS_INCOMING => Yii::t('app', 'Incoming message'),
            self::SMS_OUTGOING => Yii::t('app', 'Outgoing message'),

            self::CALL_INCOMING => Yii::t('app', 'Incoming call'),
            self::CALL_OUTGOING => Yii::t('app', 'Outgoing call'),

            self::FAX_INCOMING => Yii::t('app', 'Incoming fax'),
            self::FAX_OUTGOING => Yii::t('app', 'Outgoing fax'),

            self::CUSTOMER_TYPE_CHANGE => Yii::t('app', 'Type changed'),
            self::CUSTOMER_QUALITY_CHANGE => Yii::t('app', 'Property changed'),
        ];
    }

    /**
     * Get label for specific event type.
     */
    public static function label(string $event): string
    {
        return self::labels()[$event] ?? $event;
    }
}

