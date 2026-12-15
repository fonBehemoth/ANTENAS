<?php

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

/** Аватар без внешних сервисов (по умолчанию Filament ходит на ui-avatars.com и передаёт туда имя). */
class LocalAvatar implements AvatarProvider
{
    public function get(Model $record): string
    {
        $letter = mb_strtoupper(mb_substr(Filament::getNameForDefaultAvatar($record), 0, 1)) ?: 'A';
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#D98F3B"/><text x="32" y="42" font-family="sans-serif" font-size="30" fill="#fff" text-anchor="middle">'.htmlspecialchars($letter).'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
