<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecipeCategory extends Model
{
    protected $table = 'recipe_categories';
    
    protected $fillable = [
        'name'
    ];

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'recipe_category_id', 'id');
    }
}
