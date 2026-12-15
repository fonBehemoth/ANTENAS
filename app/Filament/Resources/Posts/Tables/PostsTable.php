<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Стаття')->searchable()->wrap(),
                TextColumn::make('published_at')->label('Опубліковано')->date('d.m.Y')->placeholder('Чернетка')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
