<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function recipes_kanban() {
        return view('recipes.recipes_kanban');
    }

    public function recipe_detail() {
        return view('recipes.recipe_detail');
    }
}
