<?php

namespace App\Filament\Resources\RecipeCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RecipeCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->label('Nombre'),
            ]);
    }
}
