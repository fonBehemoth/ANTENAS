<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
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

    protected static ?string $navigationLabel = 'Тексты сайта';

    protected static ?string $title = 'Тексты и контакты сайта';

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::get());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->persistTabInQueryString()->tabs([
                Tab::make('Главный экран')->schema([
                    TextInput::make('brand')->label('Название бренда')->required()->maxLength(40),
                    TextInput::make('hero_title')->label('Заголовок')->required()->maxLength(120),
                    Textarea::make('hero_text')->label('Подзаголовок')->rows(3)->maxLength(600),
                    TextInput::make('hero_button')->label('Текст кнопки')->maxLength(40),
                    Repeater::make('facts')->label('Цифры под заголовком')->maxItems(4)->columns(2)->schema([
                        TextInput::make('value')->label('Цифра')->required()->maxLength(20),
                        TextInput::make('label')->label('Подпись')->required()->maxLength(40),
                    ]),
                ]),
                Tab::make('Каталог и конфигуратор')->schema([
                    TextInput::make('catalog_title')->label('Заголовок каталога')->maxLength(80),
                    Textarea::make('catalog_note')->label('Примечание под каталогом')->rows(2)->maxLength(400),
                    TextInput::make('config_title')->label('Заголовок конфигуратора')->maxLength(80),
                    Textarea::make('config_note')->label('Примечание в конфигураторе')->rows(2)->maxLength(400),
                ]),
                Tab::make('Как заказать')->schema([
                    TextInput::make('steps_title')->label('Заголовок блока')->maxLength(80),
                    Repeater::make('steps')->label('Шаги')->maxItems(6)->schema([
                        TextInput::make('title')->label('Шаг')->required()->maxLength(60),
                        Textarea::make('text')->label('Описание')->rows(2)->maxLength(300),
                    ]),
                    Textarea::make('order_success')->label('Сообщение после оформления заказа')->rows(2)->maxLength(300),
                ]),
                Tab::make('Контакты и SEO')->schema([
                    Section::make('Контакты')->columns(3)->components([
                        TextInput::make('phone')->label('Телефон')->tel()->maxLength(40),
                        TextInput::make('email')->label('Email')->email()->maxLength(120),
                        TextInput::make('telegram')->label('Telegram (@ник)')->maxLength(60),
                    ]),
                    TextInput::make('footer_text')->label('Текст в подвале')->maxLength(200),
                    TextInput::make('meta_title')->label('Заголовок вкладки браузера (SEO)')->maxLength(120),
                    Textarea::make('meta_description')->label('Описание для Google (SEO)')->rows(2)->maxLength(300),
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
                        Action::make('save')->label('Сохранить')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $setting = SiteSetting::current();
        $setting->update(['data' => array_replace($setting->data ?? [], $this->form->getState())]);

        Notification::make()->title('Сохранено')->success()->send();
    }
}
