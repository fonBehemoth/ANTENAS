<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    /** Параметр без правила = доступні всі значення: показуємо їх позначеними. */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $rules = $data['option_rules'] ?? [];
        foreach (\App\Models\OptionGroup::with('values')->get() as $g) {
            $rules[$g->key] ??= $g->values->pluck('code')->all();
        }
        $data['option_rules'] = $rules;

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
