<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Resources\Products\Schemas\ProductForm;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->components([
                TextInput::make('title')->label('Заголовок')->required()->maxLength(160)
                    ->live(onBlur: true)->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')->label('Адреса (латиницею)')->required()->alphaDash()->maxLength(160)->unique(ignoreRecord: true),
                DateTimePicker::make('published_at')->label('Дата публікації')->helperText('Порожньо — чернетка, не видно на сайті.')->default(now()),
                FileUpload::make('cover')->label('Обкладинка')->image()->acceptedFileTypes(ProductForm::IMAGE_TYPES)->maxSize(4096)->disk('public')->directory('posts'),
                Textarea::make('excerpt')->label('Короткий опис (у списку статей)')->rows(2)->maxLength(400)->columnSpanFull(),
                MarkdownEditor::make('body')->label('Текст статті')->columnSpanFull(),
                Textarea::make('meta_description')->label('Опис для Google')->rows(2)->maxLength(300)->columnSpanFull(),
            ]),
        ]);
    }
}
