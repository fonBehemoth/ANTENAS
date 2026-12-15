<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Обробка')->columns(2)->components([
                Select::make('status')->label('Статус')->options(Order::STATUSES)->required()->native(),
                Select::make('payment_status')->label('Оплата')->native()
                    ->options(['unpaid' => 'Не оплачено', 'paid' => 'Оплачено', 'refunded' => 'Повернення']),
                TextInput::make('ttn')->label('ТТН Нової Пошти')->maxLength(40),
                Textarea::make('admin_note')->label('Нотатка для себе')->rows(2),
            ]),
            Section::make('Покупець')->columns(2)->components([
                TextEntry::make('name')->label('Ім’я'),
                TextEntry::make('phone')->label('Телефон')
                    ->url(fn (Order $record) => 'tel:'.preg_replace('/[^0-9+]/', '', $record->phone))
                    ->copyable(),
                TextEntry::make('city')->label('Місто'),
                TextEntry::make('delivery_point')->label('Відділення / поштомат'),
                TextEntry::make('comment')->label('Коментар')->placeholder('—')->columnSpanFull(),
            ]),
            Section::make('Склад замовлення')->components([
                TextEntry::make('items')->hiddenLabel()
                    ->state(fn (Order $record) => collect($record->items)->map(
                        fn ($i) => "{$i['name']} · {$i['sku']} · {$i['qty']} шт · ".($i['price'] * $i['qty']).' грн'
                    )->all())
                    ->listWithLineBreaks()->bulleted(),
                TextEntry::make('total')->label('Разом')->suffix(' грн')->weight('bold'),
            ]),
        ]);
    }
}
