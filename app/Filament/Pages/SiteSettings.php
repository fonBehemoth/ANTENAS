<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * Все тексты, контакты и SEO сайта на одной странице.
 *
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static ?string $navigationLabel = 'Тексти сайту';

    protected static ?string $title = 'Тексти та контакти сайту';

    protected static ?int $navigationSort = 5;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::get());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->persistTabInQueryString()->tabs([
                Tab::make('Головна')->schema([
                    TextInput::make('brand')->label('Назва бренду')->required()->maxLength(40),
                    TextInput::make('hero_title')->label('Заголовок')->required()->maxLength(120),
                    Textarea::make('hero_text')->label('Підзаголовок')->rows(3)->maxLength(600),
                    TextInput::make('hero_button')->label('Текст кнопки')->maxLength(40),
                    Repeater::make('benefits')->label('Переваги (смуга під банером)')->maxItems(5)->columns(2)->schema([
                        Select::make('icon')->label('Іконка')->native()->options(['factory' => 'Завод', 'gauge' => 'Вимірювання', 'tune' => 'Налаштування', 'truck' => 'Доставка', 'shield' => 'Гарантія', 'card' => 'Оплата', 'check' => 'Галочка', 'signal' => 'Сигнал'])->required(),
                        TextInput::make('text')->label('Текст')->required()->maxLength(60),
                    ]),
                    TextInput::make('about_title')->label('Блок «Про виробника»: заголовок')->maxLength(120),
                    Textarea::make('about_text')->label('Блок «Про виробника»: текст')->rows(3)->maxLength(800),
                    Repeater::make('about_cards')->label('Блок «Про виробника»: картки')->maxItems(4)->schema([
                        TextInput::make('title')->label('Заголовок')->required()->maxLength(80),
                        Textarea::make('text')->label('Текст')->rows(2)->maxLength(300),
                    ]),
                ]),
                Tab::make('Каталог')->schema([
                    TextInput::make('catalog_title')->label('Назва категорії')->maxLength(80),
                    MarkdownEditor::make('catalog_seo')->label('SEO-текст під товарами (згортається)'),
                    Textarea::make('order_success')->label('Повідомлення після оформлення замовлення')->rows(2)->maxLength(300),
                ]),
                Tab::make('Кастомні антени')->schema([
                    TextInput::make('custom_title')->label('Заголовок сторінки')->maxLength(80),
                    MarkdownEditor::make('custom_text')->label('Текст над формою'),
                    Textarea::make('custom_success')->label('Повідомлення після надсилання заявки')->rows(2)->maxLength(300),
                ]),
                Tab::make('Контакти')->schema([
                    Section::make()->columns(2)->components([
                        TextInput::make('phone')->label('Телефон')->tel()->maxLength(40),
                        TextInput::make('schedule')->label('Графік роботи')->maxLength(60),
                        TextInput::make('email')->label('Email')->email()->maxLength(120),
                        TextInput::make('telegram')->label('Telegram (@нік)')->maxLength(60),
                        TextInput::make('seller')->label('Продавець (ФОП, ІПН)')->maxLength(200),
                        TextInput::make('address')->label('Адреса')->maxLength(200),
                    ]),
                    TextInput::make('footer_text')->label('Текст у підвалі')->maxLength(200),
                ]),
                Tab::make('SEO')->schema([
                    TextInput::make('meta_title')->label('Заголовок головної для Google')->maxLength(120),
                    Textarea::make('meta_description')->label('Опис головної для Google')->rows(2)->maxLength(300),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Зберегти')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $setting = SiteSetting::current();
        $setting->update(['data' => array_replace($setting->data ?? [], $this->form->getState())]);

        Notification::make()->title('Збережено')->success()->send();
    }
}
