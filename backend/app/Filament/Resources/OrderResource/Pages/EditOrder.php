<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Recalculate total amount from items
        $total = 0;
        if (isset($data['items'])) {
            foreach ($data['items'] as &$item) {
                $item['subtotal'] = $item['price'] * $item['quantity'];
                $total += $item['subtotal'];
            }
        }
        $data['total_amount'] = $total;

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Замовлення успішно оновлено!';
    }
}
