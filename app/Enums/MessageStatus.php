<?php

namespace App\Enums;

enum MessageStatus: string
{
    case Unread = 'unread';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Unread => 'Belum dibaca',
            self::Read => 'Sudah dibaca',
            self::Replied => 'Sudah dibalas',
            self::Archived => 'Diarsipkan',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
