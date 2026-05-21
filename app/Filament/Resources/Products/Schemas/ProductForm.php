<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->columnSpanFull()
                    ->required()
                    ->label('Nombre de producto'),

                Select::make('categoria')
                    ->options([
                        'pollo' => 'Pollo',
                        'huevo' => 'Huevo',
                    ])
                    ->required()
                    ->label('Categoría')
                    ->selectablePlaceholder(false)
                    ->default('pollo'),
                Select::make('tipo')
                    ->options([
                        'fresco' => 'Fresco',
                        'congelado' => 'Congelado',
                    ])
                    ->required()
                    ->selectablePlaceholder(false)
                    ->default('fresco'),

                Select::make('subcategoria')
                    ->options([
                        'pieza' => 'Pieza',
                        'entero' => 'Pollo Entero',
                    ])
                    ->label('Subcategoría')
                    ->placeholder('Selecciona una opción'),

                Textarea::make('descripcion')
                    ->required()
                    ->columnSpanFull()
                    ->label('Descripción'),

                TextInput::make('peso_pieza')
                    ->label('Peso por pieza'),
                TextInput::make('peso_caja')
                    ->label('Peso por caja'),
                
                TextInput::make('unidad')
                    ->label('Contenido por caja'),
                TextInput::make('temperatura')
                    ->label('Temperatura de conservación'),

                TextInput::make('temperatura_transp')
                    ->label('Temperatura de transportación'),

                FileUpload::make('imagen')
                    ->image()
                    ->required()
                    ->columnStart(1)
                    ->label('Principal')
                    ->disk('public'),
                FileUpload::make('hover_image_path')
                    ->label('Hover')
                    ->image()
                    ->disk('public'),
            ]);
    }
}
