<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'Заказ '.$this->getRecord()->number;
    }

    protected function getHeaderActions(): array
    {
        // Удаление спрятано в меню: обычно заказ не удаляют, а ставят статус «Отменён».
        return [
            \Filament\Actions\ActionGroup::make([DeleteAction::make()]),
        ];
    }
}
