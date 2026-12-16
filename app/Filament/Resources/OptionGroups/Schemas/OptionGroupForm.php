<?php

namespace App\Filament\Resources\OptionGroups\Schemas;

use Filament\Forms\Components\FileUpload;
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
                TextInput::make('title')->label('Назва на сайті')->required()->maxLength(80),
                TextInput::make('key')->label('Ключ (латиницею)')->required()->alphaDash()->maxLength(40)->unique(ignoreRecord: true),
                TextInput::make('sort')->label('Порядок')->numeric()->default(0),
            ]),
            Repeater::make('values')->label('Варіанти')
                ->relationship()
                ->orderColumn('sort')
                ->columns(4)
                ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                ->collapsible()
                ->schema([
                    TextInput::make('label')->label('Назва')->required()->maxLength(80),
                    TextInput::make('code')->label('Код для артикулу')->required()->alphaDash()->maxLength(20),
                    TextInput::make('price_delta')->label('Доплата, грн')->numeric()->default(0),
                    Toggle::make('is_default')->label('За замовчуванням')->inline(false),
                    TagsInput::make('excludes')->label('Несумісний з кодами')
                        ->placeholder('наприклад RPS')
                        ->helperText('Коди варіантів з інших груп, які не можна обрати разом із цим.')
                        ->columnSpan(3),
                    Toggle::make('is_active')->label('Доступний')->default(true)->inline(false),
                    FileUpload::make('image')->label('Картинка (показується при виборі)')->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)
                        ->disk('public')->directory('options')->columnSpan(4),
                ])
                ->columnSpanFull(),
        ]);
    }
}
