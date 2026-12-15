<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('60s')
            ->columns([
                TextColumn::make('number')->label('№')->searchable()
                    ->description(fn (Order $r) => $r->name.' · '.$r->total.' грн · '.$r->created_at->timezone('Europe/Kyiv')->format('d.m H:i')),
                TextColumn::make('name')->label('Покупатель')->searchable(['name', 'phone'])
                    ->description(fn (Order $r) => $r->phone)->visibleFrom('md'),
                TextColumn::make('total')->label('Сумма')->suffix(' грн')->visibleFrom('md'),
                SelectColumn::make('status')->label('Статус')->options(Order::STATUSES)->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->label('Статус')->options(Order::STATUSES)->multiple()
                    ->default(['new', 'confirmed', 'paid']),
            ])
            ->recordActions([
                Action::make('call')->label('Позвонить')->icon(Heroicon::OutlinedPhone)->iconButton()
                    ->url(fn (Order $r) => 'tel:'.preg_replace('/[^0-9+]/', '', $r->phone)),
                EditAction::make()->label('Открыть'),
            ])
            ->recordUrl(fn (Order $r) => \App\Filament\Resources\Orders\OrderResource::getUrl('edit', ['record' => $r]));
    }
}
