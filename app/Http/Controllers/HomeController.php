<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

class HomeController extends Controller
{
    protected $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    public function index()
    {
        return view('index', [
            'title' => 'Inicio',
            'description' => 'Página principal de Grupo Crío',
            'menu_position' => 'top',
            'is_mobile' => $this->agent->isMobile()
        ]);
    }

    public function historia()
    {
        return view('historia', [
            'title' => 'Nuestra historia',
            'description' => 'A lo largo de nuestra historia...',
            'menu_position' => 'top',
            'is_mobile' => $this->agent->isMobile()
        ]);
    }

    public function quienesSomos()
    {
        return view('quienes-somos', [
            'title' => 'Quiénes somos',
            'description' => 'Conoce a Grupo Crío',
            'menu_position' => 'top',
            'is_mobile' => $this->agent->isMobile()
        ]);
    }

    
public function catalogo(string $categoria)
{
    // Validar que solo se acepten categorías existentes
    if (!in_array($categoria, ['pollo', 'huevo'])) {
        abort(404);
    }

    // TODO: Cuando el backend esté listo, reemplazar estos stubs con:
    //   $cart         = app(CartService::class)->getCart();
    //   $userAddresses = auth()->check() ? auth()->user()->addresses : null;
    //   $userOrders    = auth()->check() ? auth()->user()->orders : null;
    //   $catalogo      = Product::where('categoria', $categoria)->get();
    //
    // Por ahora se usan colecciones vacías para que la vista funcione sin errores.



    return view('catalogo', [
        'title'        => ucfirst($categoria),
        'description'  => "Haz tu pedido de {$categoria} Crío hasta tu hogar o negocio desde nuestro sitio web",
        'menu_position' => 'top',
        'is_mobile'    => $this->agent->isMobile(),
        'categoria'    => $categoria,
        'catalogo'     => collect([]),   // TODO: reemplazar con query real
        'cart'         => null,          // TODO: reemplazar con carrito real
        'userAddresses' => null,         // TODO: reemplazar con direcciones reales
        'userOrders'   => null,          // TODO: reemplazar con pedidos reales
    ]);
}

public function terminos()
{
    return view('terminos-de-uso', [
        'title'        => 'Términos de uso',
        'description'  => 'Términos y condiciones de uso',
        'menu_position' => 'top',
        'is_mobile'    => $this->agent->isMobile()
    ]);
}
    public function aviso()
    {
        return view('aviso-de-privacidad', [
            'title'        => 'Aviso de privacidad',
            'description'  => 'Aviso de privacidad de Grupo Crío',
            'menu_position' => 'top',
            'is_mobile'    => $this->agent->isMobile()
        ]);
    }

} // <- esta es la que falta