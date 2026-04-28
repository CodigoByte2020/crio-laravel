<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CurriculumController;

// Función helper para detectar mobile (si no quieres usar el helper global aún)
if (!function_exists('isMobile')) {
    function isMobile() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $userAgent);
    }
}

// Ruta principal
Route::get('/', function () {
    return view('index', [
        'title' => 'Inicio',
        'description' => 'Página principal de Grupo Crío',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  
    ]);
});

// Ruta de historia
Route::get('/historia', function () {
    return view('historia', [
        'title' => 'Nuestra historia',
        'description' => 'A lo largo de nuestra historia...',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  
    ]);
});

// Quiénes somos
Route::get('/quienes-somos', function () {
    return view('quienes-somos', [
        'title' => 'Quiénes somos',
        'description' => 'Conoce a Grupo Crío',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  
    ]);
});

Route::get('/terminos-de-uso', [HomeController::class, 'terminos'])->name('terminos');
Route::get('/aviso-de-privacidad', [HomeController::class, 'aviso'])->name('aviso');


// Ruta para formulario 
Route::post('/send-contact', [App\Http\Controllers\ContactController::class, 'send']);

Route::get('/productos/{categoria}', [HomeController::class, 'catalogo'])
    ->name('catalogo')
    ->where('categoria', 'pollo|huevo');


Route::post('/send-solicitud', [CurriculumController::class, 'send'])->name('solicitud.send');

Route::get('/recipes/kanban', [RecipeController::class, 'recipes_kanban'])->name('recipes.kanban');
Route::get('/recipes/detail/{recipeId}', [RecipeController::class, 'recipe_detail'])->name('recipes.detail');
Route::post('/recipes/{recipeId}/rate', [RecipeController::class, 'rate_recipe'])->name('recipes.rate');
