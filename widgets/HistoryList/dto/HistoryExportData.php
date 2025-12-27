<?php

namespace app\widgets\HistoryList\dto;

/**
 * Data Transfer Object for history export data.
 *
 * Plain text values only (no HTML).
 * Used for CSV, Excel, and other export formats.
 */
class HistoryExportData
{
    /**
     * @var string Date/time of the event
     */
    public $date;

    /**
     * @var string Username who performed the action
     */
    public $user;

    /**
     * @var string Object type (e.g., 'call', 'sms', 'task')
     */
    public $type;

    /**
     * @var string Event name in human-readable form
     */
    public $event;

    /**
     * @var string Main message content (plain text)
     */
    public $message;

    /**
     * @var array Additional custom data
     */
    public $extra = [];

    /**
     * Create from array (for backward compatibility).
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $dto = new self();

        $dto->date = $data['date'] ?? '';
        $dto->user = $data['user'] ?? '';
        $dto->type = $data['type'] ?? '';
        $dto->event = $data['event'] ?? '';
        $dto->message = $data['message'] ?? '';

        // Store any extra fields
        $knownKeys = ['date', 'user', 'type', 'event', 'message'];
        $dto->extra = array_diff_key($data, array_flip($knownKeys));

        return $dto;
    }

    /**
     * Convert to array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_merge([
            'date' => $this->date,
            'user' => $this->user,
            'type' => $this->type,
            'event' => $this->event,
            'message' => $this->message,
        ], $this->extra);
    }

    /**
     * Get values in default column order for export.
     *
     * @return array
     */
    public function toRow(): array
    {
        return [
            $this->date,
            $this->user,
            $this->type,
            $this->event,
            $this->message,
        ];
    }
}

