<?php

namespace App\Filament\Resources\OptionGroups\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Параметр'),
                TextColumn::make('values.label')->label('Варианты')->badge()->separator(','),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
