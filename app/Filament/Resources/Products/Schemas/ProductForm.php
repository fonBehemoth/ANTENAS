<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    /** Только растровые картинки: SVG и прочее не принимаем. */
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Основное')->columns(2)->components([
                TextInput::make('name')->label('Название')->required()->maxLength(120)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')->label('Адрес (латиницей)')->required()->maxLength(120)
                    ->alphaDash()->unique(ignoreRecord: true),
                Select::make('type')->label('Тип')->options(Product::TYPES)->required()->default('yagi'),
                TextInput::make('base_price')->label('Базовая цена')->required()->numeric()->minValue(0)->suffix('грн'),
                Toggle::make('is_active')->label('Показывать на сайте')->default(true),
                TextInput::make('sort')->label('Порядок')->numeric()->default(0),
            ]),
            Section::make('Фото')->components([
                FileUpload::make('image')->label('Главное фото')
                    ->image()->acceptedFileTypes(self::IMAGE_TYPES)->maxSize(4096)
                    ->disk('public')->directory('products')->imageEditor(),
                FileUpload::make('gallery')->label('Дополнительные фото')
                    ->image()->multiple()->reorderable()->maxFiles(8)
                    ->acceptedFileTypes(self::IMAGE_TYPES)->maxSize(4096)
                    ->disk('public')->directory('products'),
            ]),
            Section::make('Характеристики')->columns(3)->components([
                TextInput::make('elements')->label('Элементов')->numeric()->minValue(1),
                TextInput::make('gain')->label('Усиление, дБи')->numeric(),
                TextInput::make('beam')->label('Ширина луча')->placeholder('35–40°')->maxLength(40),
                TagsInput::make('frequencies')->label('Частоты, МГц')->required()
                    ->placeholder('Введите частоту и нажмите Enter')
                    ->nestedRecursiveRules(['integer', 'between:1,100000'])
                    ->columnSpanFull(),
                Textarea::make('description')->label('Описание')->rows(5)->columnSpanFull(),
            ]),
        ]);
    }
}
