<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Filament\Resources\ProductoResource\RelationManagers;
use App\Models\Producto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nombre')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('descripcion')
                ->rows(3)
                ->maxLength(1000),

            Forms\Components\TextInput::make('imagen_url')
                ->label('URL de la imagen')
                ->url()
                ->maxLength(255),

            Forms\Components\TextInput::make('precio_rango')
                ->label('Rango de precio')
                ->maxLength(255),

            Forms\Components\TextInput::make('enlace_afiliado')
                ->label('Enlace de afiliado')
                ->url()
                ->maxLength(255),

            Forms\Components\Select::make('categoria')
                ->options([
                    'Alimentación' => 'Alimentación',
                    'Juguetes' => 'Juguetes',
                    'Higiene' => 'Higiene',
                    'Camas' => 'Camas',
                    'Accesorios' => 'Accesorios',
                ])
                ->required(),
        ]);
    }


    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nombre')->searchable(),
            Tables\Columns\TextColumn::make('categoria')->sortable(),
            Tables\Columns\TextColumn::make('precio_rango'),
            Tables\Columns\ImageColumn::make('imagen_url')
                ->label('Imagen')
                ->height(50),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }
}
