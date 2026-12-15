<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->components([
                TextInput::make('title')->label('Заголовок')->required()->maxLength(120)
                    ->live(onBlur: true)->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')->label('Адреса (латиницею)')->required()->alphaDash()->maxLength(120)->unique(ignoreRecord: true)
                    ->notIn(['admin', 'antenny', 'blog', 'koshyk', 'obrane', 'poshuk', 'order', 'livewire', 'storage', 'up']),
                MarkdownEditor::make('body')->label('Текст сторінки')->columnSpanFull(),
            ]),
            Section::make('Показ і SEO')->columns(3)->components([
                Toggle::make('is_published')->label('Опублікована')->default(true),
                Toggle::make('in_topbar')->label('У верхньому меню'),
                Toggle::make('in_footer')->label('У підвалі')->default(true),
                TextInput::make('sort')->label('Порядок')->numeric()->default(0),
                TextInput::make('meta_title')->label('Заголовок для Google')->maxLength(120)->columnSpan(2),
                Textarea::make('meta_description')->label('Опис для Google')->rows(2)->maxLength(300)->columnSpanFull(),
            ]),
        ]);
    }
}
