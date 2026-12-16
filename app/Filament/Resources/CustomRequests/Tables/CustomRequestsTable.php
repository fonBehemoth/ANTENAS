<?php

namespace App\Filament\Resources\CustomRequests\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CustomRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->poll('60s')
            ->columns([
                TextColumn::make('name')->label('Заявка')->description(fn ($record) => $record->phone)->searchable(['name', 'phone', 'task']),
                TextColumn::make('task')->label('Задача')->limit(70)->wrap()->visibleFrom('md'),
                TextColumn::make('created_at')->label('Дата')->dateTime('d.m H:i')->visibleFrom('sm'),
                ToggleColumn::make('is_done')->label('Опрацьовано'),
            ])
            ->filters([TernaryFilter::make('is_done')->label('Стан')->trueLabel('Опрацьовані')->falseLabel('Нові')])
            ->recordActions([EditAction::make()]);
    }
}
