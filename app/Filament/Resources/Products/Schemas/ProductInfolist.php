<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('descripcion'),
                ImageEntry::make('imagen')
                    ->placeholder('-')
                    ->label('Imagen'),
                ImageEntry::make('hover_image_path')
                    ->placeholder('-')
                    ->label('Imagen hover'),
                TextEntry::make('hover_image'),
                TextEntry::make('tipo'),
                TextEntry::make('unidad')
                    ->placeholder('-'),
                TextEntry::make('categoria'),
                TextEntry::make('subcategoria')
                    ->placeholder('-'),
                TextEntry::make('rapidin')
                    ->placeholder('-'),
                TextEntry::make('peso_pieza')
                    ->placeholder('-'),
                TextEntry::make('peso_caja')
                    ->placeholder('-'),
                TextEntry::make('temperatura')
                    ->placeholder('-'),
                TextEntry::make('temperatura_transp')
                    ->placeholder('-'),
            ]);
    }
}
