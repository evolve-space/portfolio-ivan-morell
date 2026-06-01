<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CalendarioReservas extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static string $view = 'filament.pages.calendario-reservas';

    protected static ?string $navigationLabel = 'Calendario de Reservas';

    protected static ?string $slug = 'calendario-reservas';

    public array $events = [];

    public function mount(): void
    {
        $this->events = \App\Models\Reserva::all()->map(function ($reserva) {
            return [
                'id' => $reserva->id,
                'title' => $reserva->nombre_animal . ' (' . $reserva->nombre_persona . ')',
                'start' => $reserva->fecha_inicio->toDateString(),
                'end' => $reserva->fecha_fin->addDay()->toDateString(),
                'color' => match ($reserva->estado) {
                    'pendiente' => '#fbbf24',   // Amarillo
                    'confirmada' => '#22c55e',  // Verde
                    'cancelada' => '#ef4444',   // Rojo
                    default => '#9ca3af',       // Gris si algo raro
                },
            ];
        })->toArray();
        
    }

    protected function getViewData(): array
    {
        return [
            'events' => $this->events,
        ];
    }
}
