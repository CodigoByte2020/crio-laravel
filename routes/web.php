<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;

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
        'is_mobile' => isMobile()  // 👈 Agregamos esto
    ]);
});

// Ruta de historia
Route::get('/historia', function () {
    return view('historia', [
        'title' => 'Nuestra historia',
        'description' => 'A lo largo de nuestra historia...',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  // 👈 Agregamos esto
    ]);
});

// Quiénes somos
Route::get('/quienes-somos', function () {
    return view('quienes-somos', [
        'title' => 'Quiénes somos',
        'description' => 'Conoce a Grupo Crío',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  // 👈 Agregamos esto
    ]);
});

// Términos de uso
Route::get('/terminos-de-uso', function () {
    return view('terminos-de-uso', [
        'title' => 'Términos de uso',
        'description' => 'Términos y condiciones de uso',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  // 👈 Agregamos esto
    ]);
});

// Aviso de privacidad
Route::get('/aviso-de-privacidad', function () {
    return view('aviso-de-privacidad', [
        'title' => 'Aviso de privacidad',
        'description' => 'Aviso de privacidad de Grupo Crío',
        'menu_position' => 'top',
        'is_mobile' => isMobile()  // 👈 Agregamos esto
    ]);
});

// Rutas de productos (catálogo)
// Antes en CI3 eran vistas separadas productos.huevo y productos.pollo
// Ahora una sola ruta dinámica maneja ambas categorías via HomeController@catalogo

Route::get('/productos/{categoria}', [HomeController::class, 'catalogo'])
     ->name('catalogo')
     ->where('categoria', 'pollo|huevo');

Route::get('/recipes/kanban', [RecipeController::class, 'recipes_kanban']);
Route::get('/recipes/detail', [RecipeController::class, 'recipe_detail']);
