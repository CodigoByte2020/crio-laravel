<?php

namespace App\Filament\Resources\RecipeCategories;

use App\Filament\Resources\RecipeCategories\Pages\CreateRecipeCategory;
use App\Filament\Resources\RecipeCategories\Pages\EditRecipeCategory;
use App\Filament\Resources\RecipeCategories\Pages\ListRecipeCategories;
use App\Filament\Resources\RecipeCategories\Pages\ViewRecipeCategory;
use App\Filament\Resources\RecipeCategories\Schemas\RecipeCategoryForm;
use App\Filament\Resources\RecipeCategories\Schemas\RecipeCategoryInfolist;
use App\Filament\Resources\RecipeCategories\Tables\RecipeCategoriesTable;
use App\Models\RecipeCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class RecipeCategoryResource extends Resource
{
    protected static ?string $model = RecipeCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Categorías de Recetas';

    protected static ?string $pluralModelLabel = 'Categorías de Recetas';

    protected static ?string $modelLabel = 'Categoría de Receta';

    public static function form(Schema $schema): Schema
    {
        return RecipeCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RecipeCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RecipeCategoriesTable::configure($table);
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
            'index' => ListRecipeCategories::route('/'),
            'create' => CreateRecipeCategory::route('/create'),
            // 'view' => ViewRecipeCategory::route('/{record}'),
            'edit' => EditRecipeCategory::route('/{record}/edit'),
        ];
    }
}
