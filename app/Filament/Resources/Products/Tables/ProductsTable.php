<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->imageHeight(56),
                TextColumn::make('name')->label('Название')->searchable(),
                TextColumn::make('type')->label('Тип')->formatStateUsing(fn ($state) => Product::TYPES[$state] ?? $state)->visibleFrom('md'),
                TextColumn::make('base_price')->label('Цена')->suffix(' грн')->sortable(),
                ToggleColumn::make('is_active')->label('На сайте'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
