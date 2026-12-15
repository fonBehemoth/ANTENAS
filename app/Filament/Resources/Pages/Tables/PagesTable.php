<?php

namespace App\Filament\Resources\Pages\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Сторінка')->searchable(),
                ToggleColumn::make('is_published')->label('Опублікована'),
                ToggleColumn::make('in_topbar')->label('Верхнє меню')->visibleFrom('md'),
                ToggleColumn::make('in_footer')->label('Підвал')->visibleFrom('md'),
            ])
            ->recordActions([
                Action::make('open')->label('Відкрити')->icon('heroicon-o-arrow-top-right-on-square')->iconButton()->url(fn ($record) => route('page', $record->slug), true),
                EditAction::make(), DeleteAction::make(),
            ]);
    }
}
