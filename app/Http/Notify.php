<?php

namespace App\Http;

use App\Models\AppNotification;
use App\Models\User;

class Notify
{
    public static function send(int $userId, string $type, string $title, ?string $body = null, ?string $link = null): void
    {
        AppNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'link' => $link,
        ]);
    }

    public static function toAdmins(string $type, string $title, ?string $body = null, ?string $link = null): void
    {
        User::where('role', 'admin')->get()->each(function ($admin) use ($type, $title, $body, $link) {
            static::send($admin->id, $type, $title, $body, $link);
        });
    }
}
