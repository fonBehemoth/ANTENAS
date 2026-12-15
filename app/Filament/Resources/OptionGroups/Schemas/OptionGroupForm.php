<?php

namespace App\Filament\Resources\OptionGroups\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OptionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(3)->components([
                TextInput::make('title')->label('Название на сайте')->required()->maxLength(80),
                TextInput::make('key')->label('Ключ (латиницей)')->required()->alphaDash()->maxLength(40)->unique(ignoreRecord: true),
                TextInput::make('sort')->label('Порядок')->numeric()->default(0),
            ]),
            Repeater::make('values')->label('Варианты')
                ->relationship()
                ->orderColumn('sort')
                ->columns(4)
                ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                ->collapsible()
                ->schema([
                    TextInput::make('label')->label('Название')->required()->maxLength(80),
                    TextInput::make('code')->label('Код для артикула')->required()->alphaDash()->maxLength(20),
                    TextInput::make('price_delta')->label('Доплата, грн')->numeric()->default(0),
                    Toggle::make('is_default')->label('По умолчанию')->inline(false),
                    TagsInput::make('excludes')->label('Несовместим с кодами')
                        ->placeholder('например RPS')
                        ->helperText('Коды вариантов из других групп, которые нельзя выбрать вместе с этим.')
                        ->columnSpan(3),
                    Toggle::make('is_active')->label('Доступен')->default(true)->inline(false),
                ])
                ->columnSpanFull(),
        ]);
    }
}
