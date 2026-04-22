<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RecipeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nombre'),
                TextEntry::make('description')
                    ->label('Descripción')
                    ->placeholder('-'),
                TextEntry::make('preparation')
                    ->label('Preparación')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('published')
                    ->boolean()
                    ->label('Publicado'),
                ImageEntry::make('image')
                    ->placeholder('-')
                    ->label('Imagen'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-')
                    ->label('Creado en'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-')
                    ->label('Actualizado en'),
                TextEntry::make('category.name')
                    ->placeholder('-')
                    ->label('Categoría'),
                TextEntry::make('video_url')
                    ->label('URL del video')
                    ->url(fn ($record) => $record->video_url)
                    ->openUrlInNewTab(),
            ]);
    }
}
