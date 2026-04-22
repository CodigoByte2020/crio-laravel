<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nombre'),
                Select::make('recipe_category_id')  
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->preload()
                    ->nullable()
                    ->placeholder('Selecciona una opción'),
                
                Textarea::make('ingredients')
                    ->label('Ingredientes')
                    ->columnSpanFull(),
                    
                Textarea::make('procedure')
                    ->label('Procedimiento')
                    ->columnSpanFull(),                               
                
                TextInput::make('video_url')
                    ->label('URL del video')
                    ->url()
                    ->nullable(),
                Toggle::make('published')
                    ->required()
                    ->label('Publicado'), 

                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->label('Imagen'),
            ]);
    }
}
