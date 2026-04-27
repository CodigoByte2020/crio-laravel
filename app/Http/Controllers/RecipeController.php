<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeCategory;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function recipes_kanban(Request $request) {
        $categories = RecipeCategory::all();
        $categoryId = $request->input('categoryId');
        $search = $request->input('search');
        $recipes = Recipe::when($categoryId && !$search, function ($query) use ($categoryId) {
            return $query->where('recipe_category_id', $categoryId);
        })->when($search, function ($query) use ($search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })->where('published', true)
        ->orderBy('video_url', 'desc')
        ->orderBy('created_at', 'desc')
        ->paginate(9);
        return view('recipes.recipes_kanban', [
            'categories' => $categories,
            'recipes'    => $recipes,
            'categoryId' => $categoryId,
        ]);
    }

    public function recipe_detail(string $recipeId) {
        $recipe = Recipe::find($recipeId);
        $relatedRecipes = Recipe::where('recipe_category_id', '=', $recipe->recipe_category_id)
            ->where('id', '!=', $recipe->id)
            ->where('published', '=', true)
            ->orderBy('video_url', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('recipes.recipe_detail', [
            'recipe' => $recipe, 
            'relatedRecipes' => $relatedRecipes
        ]);
    }

    public function rate_recipe(Request $request, string $recipeId) {
        $recipe = Recipe::findOrFail($recipeId);
        $newRating = (int) $request->input('rating');
        if ($recipe->rating === null) {
            $recipe->rating = $newRating;
        } else {
            $recipe->rating = round(($recipe->rating + $newRating) / 2);
        }
        $recipe->save();
        return redirect()->route('recipes.detail', ['recipeId' => $recipeId]);
    }
}
