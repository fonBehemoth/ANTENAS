<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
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
    /** Лише растрові зображення: SVG та інше не приймаємо. */
    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Основне')->columns(2)->components([
                TextInput::make('name')->label('Назва')->required()->maxLength(160)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')->label('Адреса (латиницею)')->required()->maxLength(120)->alphaDash()->unique(ignoreRecord: true),
                Select::make('type')->label('Тип')->options(Product::TYPES)->required()->default('yagi')->native(),
                TextInput::make('sku')->label('Артикул (необов’язково)')->maxLength(40),
                TextInput::make('base_price')->label('Базова ціна')->required()->numeric()->minValue(0)->suffix('грн'),
                TextInput::make('old_price')->label('Стара ціна (закреслена)')->numeric()->minValue(0)->suffix('грн'),
                Toggle::make('is_active')->label('Показувати на сайті')->default(true),
                Toggle::make('in_stock')->label('В наявності')->default(true),
                Toggle::make('is_featured')->label('На головній')->default(true),
                TextInput::make('sort')->label('Порядок')->numeric()->default(0),
            ]),
            Section::make('Фото')->components([
                FileUpload::make('image')->label('Головне фото')
                    ->image()->acceptedFileTypes(self::IMAGE_TYPES)->maxSize(4096)
                    ->disk('public')->directory('products')->imageEditor(),
                FileUpload::make('gallery')->label('Додаткові фото')
                    ->image()->multiple()->reorderable()->maxFiles(8)
                    ->acceptedFileTypes(self::IMAGE_TYPES)->maxSize(4096)
                    ->disk('public')->directory('products'),
            ]),
            Section::make('Параметри в конфігураторі')
                ->description('Позначте, що доступно для цієї антени. Нічого не позначено — параметр не показується.')
                ->columns(2)->collapsible()
                ->components(fn () => \App\Models\OptionGroup::with('values')->orderBy('sort')->get()->map(
                    fn ($g) => CheckboxList::make("option_rules.{$g->key}")->label($g->title)
                        ->options($g->values->pluck('label', 'code')->all())
                        ->default($g->values->pluck('code')->all())
                )->all()),
            Section::make('Характеристики')->columns(3)->components([
                TextInput::make('elements')->label('Елементів')->numeric()->minValue(1),
                TextInput::make('gain')->label('Підсилення, дБі')->numeric(),
                TextInput::make('beam')->label('Ширина променя')->placeholder('35–40°')->maxLength(40),
                TagsInput::make('frequencies')->label('Частоти, МГц')->required()
                    ->placeholder('Введіть частоту й натисніть Enter')
                    ->nestedRecursiveRules(['integer', 'between:1,100000'])
                    ->helperText('Якщо увімкнено «Будь-яка частота» — достатньо двох значень: мінімум і максимум.')
                    ->columnSpanFull(),
                Toggle::make('freq_any')->label('Будь-яка частота в межах (покупець вводить свою)')->columnSpanFull(),
                Repeater::make('specs')->label('Додаткові характеристики')->columns(2)->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->label('Назва')->required()->maxLength(80),
                        TextInput::make('value')->label('Значення')->required()->maxLength(160),
                    ])->defaultItems(0)->reorderable(),
            ]),
            Section::make('Опис')->components([
                Textarea::make('short_description')->label('Короткий опис (під назвою)')->rows(2)->maxLength(400),
                MarkdownEditor::make('description')->label('Повний опис (вкладка «Опис»)'),
            ]),
            Section::make('SEO')->collapsed()->components([
                TextInput::make('meta_title')->label('Заголовок для Google')->maxLength(160),
                Textarea::make('meta_description')->label('Опис для Google')->rows(2)->maxLength(300),
            ]),
        ]);
    }
}
