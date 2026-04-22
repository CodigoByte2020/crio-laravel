<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    protected $table = 'recipes';

    protected $fillable = [
        'name',
        'ingredients',
        'procedure',
        'rating',
        'published',
        'image',
        'video_url',
        'recipe_category_id',
    ];
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'rating' => 'integer',
        ];
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(RecipeCategory::class, 'recipe_category_id', 'id');
    }
}
