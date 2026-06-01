<?php

namespace App\Filament\Resources\ReservaResource\Pages;

use App\Filament\Resources\ReservaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Notifications\ReservaValidada;


class EditReserva extends EditRecord
{
    protected static string $resource = ReservaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $reserva = $this->record;

        // Si el estado va a cambiar a confirmada y antes no lo era
        if ($data['estado'] === 'confirmada' && $reserva->estado !== 'confirmada') {
            // Enviar notificación al usuario dueño de la reserva
            $reserva->user?->notify(new ReservaValidada($reserva));
        }

        return $data;
    }

}
