<?php

namespace App\Filament\Resources\Reviews\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Відгук')->description(fn ($record) => str($record->text)->limit(80))->wrap()->searchable(['name', 'text']),
                TextColumn::make('product.name')->label('Товар')->visibleFrom('md'),
                TextColumn::make('rating')->label('★')->badge()->color(fn ($state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger')),
                ToggleColumn::make('is_approved')->label('На сайті'),
            ])
            ->filters([TernaryFilter::make('is_approved')->label('Показ')->trueLabel('Схвалені')->falseLabel('Очікують перевірки')])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
