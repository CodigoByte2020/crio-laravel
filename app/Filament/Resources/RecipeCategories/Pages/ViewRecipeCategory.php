<?php

namespace App\Filament\Resources\RecipeCategories\Pages;

use App\Filament\Resources\RecipeCategories\RecipeCategoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRecipeCategory extends ViewRecord
{
    protected static string $resource = RecipeCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
