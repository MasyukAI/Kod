<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use InvalidArgumentException;

enum ActionType: string implements HasLabel
{
    case OPEN_URL = 'Open URL';
    case OPEN_SECURE_URL = 'Open Secure URL';
    case DISPLAY_MESSAGE = 'Display Message';
    case CONNECT_FACE_TIME = 'Connect with FaceTime';
    case CONNECT_WHATS_APP = 'Connect with WhatsApp';
    case MAKE_CALL = 'Make Call';
    case COMPOSE_EMAIL = 'Compose Email';
    case CONNECT_IMESSAGE = 'Connect with iMessage';
    case SEND_SMS = 'Send SMS';

    /**
     * Convert a string label (e.g. from the database)
     * into the corresponding enum case.
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'Open URL' => self::OPEN_URL,
            'Open Secure URL' => self::OPEN_SECURE_URL,
            'Display Message' => self::DISPLAY_MESSAGE,
            'Connect with FaceTime' => self::CONNECT_FACE_TIME,
            'Connect with WhatsApp' => self::CONNECT_WHATS_APP,
            'Make Call' => self::MAKE_CALL,
            'Compose Email' => self::COMPOSE_EMAIL,
            'Connect with iMessage' => self::CONNECT_IMESSAGE,
            'Send SMS' => self::SEND_SMS,
            default => throw new InvalidArgumentException(
                "Unknown ActionType value: {$value}"
            ),
        };
    }

    /**
     * Return the integer ID associated with each action.
     * (Based on your table’s 5th column.)
     */
    public static function getId(string $value): int
    {
        return match ($value) {
            'Open URL' => 1,
            'Open Secure URL' => 2,
            'Display Message' => 3,
            'Connect with FaceTime' => 4,
            'Connect with WhatsApp' => 5,
            'Make Call' => 6,
            'Compose Email' => 7,
            'Connect with iMessage' => 8,
            'Send SMS' => 9,
            default => throw new InvalidArgumentException("Unknown ActionType value: {$value}"),
        };
    }

    /**
     * Return a human-friendly label for display.
     */
    public function getLabel(): ?string
    {
        return match ($this) {
            self::OPEN_URL => 'Open URL',
            self::OPEN_SECURE_URL => 'Open Secure URL',
            self::DISPLAY_MESSAGE => 'Display Message',
            self::CONNECT_FACE_TIME => 'Connect with FaceTime',
            self::CONNECT_WHATS_APP => 'Connect with WhatsApp',
            self::MAKE_CALL => 'Make Call',
            self::COMPOSE_EMAIL => 'Compose Email',
            self::CONNECT_IMESSAGE => 'Connect with iMessage',
            self::SEND_SMS => 'Send SMS',
        };
    }
}
