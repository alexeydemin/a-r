<?php

namespace app\widgets\HistoryList\dto;

use app\models\User;

/**
 * Data Transfer Object for history item view rendering.
 *
 * Provides type-safe, documented structure instead of raw arrays.
 * Makes handler output explicit and IDE-friendly.
 */
class HistoryViewData
{
    /**
     * @var User|null User who performed the action
     */
    public $user;

    /**
     * @var string Main content/body text (may contain HTML)
     */
    public $body;

    /**
     * @var string CSS class for the icon
     */
    public $iconClass;

    /**
     * @var string|null Footer text
     */
    public $footer;

    /**
     * @var string|null Datetime for footer
     */
    public $footerDatetime;

    /**
     * @var string|null Additional content block
     */
    public $content;

    /**
     * @var bool Whether to show incoming icon style
     */
    public $iconIncome = false;

    /**
     * @var string|null Datetime for body section
     */
    public $bodyDatetime;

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

        $dto->user = $data['user'] ?? null;
        $dto->body = $data['body'] ?? '';
        $dto->iconClass = $data['iconClass'] ?? '';
        $dto->footer = $data['footer'] ?? null;
        $dto->footerDatetime = $data['footerDatetime'] ?? null;
        $dto->content = $data['content'] ?? null;
        $dto->iconIncome = $data['iconIncome'] ?? false;
        $dto->bodyDatetime = $data['bodyDatetime'] ?? null;

        // Store any extra fields
        $knownKeys = ['user', 'body', 'iconClass', 'footer', 'footerDatetime',
                      'content', 'iconIncome', 'bodyDatetime'];
        $dto->extra = array_diff_key($data, array_flip($knownKeys));

        return $dto;
    }

    /**
     * Convert to array (for view compatibility).
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_merge([
            'user' => $this->user,
            'body' => $this->body,
            'iconClass' => $this->iconClass,
            'footer' => $this->footer,
            'footerDatetime' => $this->footerDatetime,
            'content' => $this->content,
            'iconIncome' => $this->iconIncome,
            'bodyDatetime' => $this->bodyDatetime,
        ], $this->extra);
    }
}

