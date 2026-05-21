<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Slide;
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
        $slides = Slide::whereIn('section', ['main_banner', 'secondary_banner'])
            ->orderBy('section')
            ->orderBy('order')
            ->get()
            ->groupBy('section');

        $bannerSlides = $slides->get('main_banner');
        $networkSlides = $slides->get('secondary_banner');


        return view('index', [
            'title' => 'Inicio',
            'description' => 'Página principal de Grupo Crío',
            'menu_position' => 'top',
            'is_mobile' => $this->agent->isMobile(),
            'bannerSlides' => $bannerSlides,
            'networkSlides' => $networkSlides,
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
        $catalogo = Product::where('categoria', $categoria)->get();
        return view('catalogo', [
            'title'        => ucfirst($categoria),
            'description'  => "Haz tu pedido de {$categoria} Crío hasta tu hogar o negocio desde nuestro sitio web",
            'menu_position' => 'top',
            'is_mobile'    => $this->agent->isMobile(),
            'categoria'    => $categoria,
            'catalogo'     => $catalogo,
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
}