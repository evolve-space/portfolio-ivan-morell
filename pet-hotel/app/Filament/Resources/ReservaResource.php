<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservaResource\Pages;
use App\Models\Reserva;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class ReservaResource extends Resource
{
    protected static ?string $model = Reserva::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nombre_persona')->required()->maxLength(255),
            TextInput::make('num_telefono')->required()->maxLength(15),
            TextInput::make('nombre_animal')->required()->maxLength(255),
            TextInput::make('raza_animal')->maxLength(255),
            TextInput::make('precio')
                ->label('Precio (en €)')
                ->numeric()
                ->step(0.01)
                ->required()
                ->minValue(0)
                ->suffix('€')
                ->dehydrated(true), // 👈 sin transformaciones innecesarias

            DatePicker::make('fecha_inicio')->required(),
            DatePicker::make('fecha_fin')->required(),
            Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'confirmada' => 'Confirmada',
                    'cancelada' => 'Cancelada',
                    'pagado' => 'Pagado',
                ])
                ->default('pendiente')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->formatStateUsing(fn($state, $record) => "{$record->user_id} - {$state}")
                    ->sortable()
                    ->searchable(),
                TextColumn::make('nombre_persona')->searchable()->sortable(),
                TextColumn::make('num_telefono'),
                TextColumn::make('nombre_animal'),
                TextColumn::make('mascotas')
    ->label('Mascotas')
    ->formatStateUsing(function ($state, $record) {
        // Si hay mascotas asociadas por la relación, las mostramos
        if ($record->mascotas && $record->mascotas->isNotEmpty()) {
            return $record->mascotas->pluck('nombre')->filter()->join(', ');
        }

        // Si no, usamos el campo suelto 'nombre_animal'
        return $record->nombre_animal ?? '—';
    })
    ->html()
    ->searchable(false),

                TextColumn::make('fecha_inicio')->date(),
                TextColumn::make('fecha_fin')->date(),
                TextColumn::make('precio')
                    ->label('Precio')
                    ->formatStateUsing(fn($state) => number_format($state / 100, 2, ',', '.') . ' €')
                    ->sortable(),

                BadgeColumn::make('estado')->colors([
                    'warning' => 'pendiente',
                    'success' => 'confirmada',
                    'danger' => 'cancelada',
                    'purple' => 'pagado',
                ]),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'confirmada' => 'Confirmada',
                        'cancelada' => 'Cancelada',
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservas::route('/'),
            'create' => Pages\CreateReserva::route('/create'),
            'edit' => Pages\EditReserva::route('/{record}/edit'),
        ];
    }
}
