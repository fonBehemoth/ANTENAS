<?php

namespace App\Filament\Resources\CustomRequests\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Заявка')->columns(2)->components([
                TextInput::make('name')->label('Ім’я')->disabled(),
                TextInput::make('phone')->label('Телефон')->disabled()
                    ->suffixAction(fn ($state) => $state ? \Filament\Actions\Action::make('call')->icon('heroicon-o-phone')->url('tel:'.preg_replace('/[^0-9+]/', '', $state)) : null),
                TextInput::make('frequency')->label('Частота')->disabled(),
                TextInput::make('connector')->label('Роз’єм')->disabled(),
                TextInput::make('cable')->label('Кабель')->disabled(),
                Textarea::make('task')->label('Задача')->disabled()->rows(5)->columnSpanFull(),
            ]),
            Section::make('Обробка')->components([
                Toggle::make('is_done')->label('Опрацьовано'),
                Textarea::make('admin_note')->label('Нотатка (бачите тільки ви)')->rows(3),
            ]),
        ]);
    }
}
