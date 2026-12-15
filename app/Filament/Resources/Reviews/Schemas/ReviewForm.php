<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->components([
                Select::make('product_id')->label('Товар')->relationship('product', 'name')->required()->native(),
                TextInput::make('name')->label('Ім’я')->required()->maxLength(80),
                Select::make('rating')->label('Оцінка')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'])->required()->native(),
                Toggle::make('is_approved')->label('Показувати на сайті')->inline(false),
                Textarea::make('text')->label('Відгук')->rows(4)->required()->maxLength(2000)->columnSpanFull(),
                Textarea::make('reply')->label('Ваша відповідь (видно під відгуком)')->rows(3)->maxLength(2000)->columnSpanFull(),
            ]),
        ]);
    }
}
