@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/estilos.about.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/scripts.about.js') }}"></script>
@endpush

@section('content')
<section class="about" id="about-section">

    {{-- INTRO --}}
    <div class="intro">
        <div class="intro__bg intro__item pos-r ov-h">
            <ul id="cbp-bislideshow" class="cbp-bislideshow">
                <li><img src="/assets/img/about/intro.jpg" alt="grupo crio"/></li>
                <li><img src="/assets/img/about/intro2.jpg" alt="grupo crio"/></li>
            </ul>
        </div>
        <article class="intro__info intro__item">
            <div class="intro__content">
                <div class="intro__img animated fadeInUpShort go delay-500">
                    <img src="/assets/img/about/SiempreFrescoSiempreSabroso.png" alt="grupo crio">
                </div>
                <h1 class="intro__title animated fadeInRightShort go delay-750">Con más de 50 años como productores y comercializadores de huevo y pollo.</h1>
                <p class="intro__text animated fadeInRightShort go delay-1000">Nos establecemos como empresa líder en el Sureste Mexicano cubriendo además de los estados peninsulares, Tabasco, Chiapas y el Sur de Veracruz. En el panorama nacional nos posicionamos entre los 5 primeros más importantes productores de huevo. Nuestro compromiso es llevar los mejores productos <b>De la granja a tu mesa.</b></p>
            </div>
        </article>
    </div>

    {{-- VIDEO (solo desktop) --}}
    <div class="video">
        @if(!$is_mobile)
            <video class="video__bg no-touch" id="player" muted loop autoplay playsinline>
                <source src="/assets/video/about.webm" type="video/webm">
                <source src="/assets/video/about.ogg" type="video/ogg">
                <source src="/assets/video/about.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        @endif
    </div>

    {{-- MISIÓN --}}
    <div class="mision">
        <div class="about__item mision">
            <div class="about__item-content text-right">
                <div class="about__item-info m-l-auto">
                    <h2 class="about__item-title animated fadeInLeftShort">Nuestra misión</h2>
                    <p class="about__item-text animated fadeInLeftShort">Criorizamos a nuestros clientes con productos y servicios frescos de calidad e inocuidad</p>
                </div>
            </div>
            <div class="about__item-content bg"></div>
            <div class="about__item-line"></div>
        </div>
    </div>

    {{-- VISIÓN --}}
    <div class="vision">
        <div class="vision__content">
            <h2 class="vision__title animated fadeInUpShort">Nuestra visión</h2>
            <p class="vision__text animated fadeInUpShort">
                <span id="vision-text-1">Duplicar la rentabilidad del negocio con un crecimiento</span><br>
                <span id="vision-text-2">sostenido y sustentable en los proximos 10 años</span>
            </p>
        </div>
    </div>

    {{-- VALORES --}}
    <div class="valores">
        <div class="valores__row">
            <div class="valores__item responsabilidad">
                <div class="valores__item-img"></div>
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Responsabilidad</p>
                    <p class="valores__item-text">El saber hacer y saber ser en nuestras actividades diarias.</p>
                </div>
            </div>
            <div class="valores__item perseverancia red">
                <div class="valores__item-img"></div>
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Perseverancia</p>
                    <p class="valores__item-text">Esfuerzo para seguir adelante hasta alcanzar nuestros sueños y metas organizacionales.</p>
                </div>
            </div>
        </div>
        <div class="valores__row">
            <div class="valores__item creatividad flex-justify-between">
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Creatividad</p>
                    <p class="valores__item-text">Transformamos las ideas en hechos.</p>
                </div>
                <div class="valores__item-img"></div>
            </div>
            <div class="valores__item austeridad red">
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Austeridad</p>
                    <p class="valores__item-text">Es una oportunidad para transformar pequeñas limitaciones en nuestras grandes ideas.</p>
                </div>
                <div class="valores__item-img"></div>
            </div>
        </div>
        <div class="valores__row">
            <div class="valores__item compromiso red flex-justify-between">
                <div class="valores__item-img"></div>
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Compromiso</p>
                    <p class="valores__item-text">Aseguramos la calidad en lo que hacemos de nuestro personal y nuestra marca.</p>
                </div>
            </div>
            <div class="valores__item honestidad">
                <div class="valores__item-img"></div>
                <div class="valores__item-content animated fadeInRightShort">
                    <p class="valores__item-title">Honestidad</p>
                    <p class="valores__item-text">Actuamos con transparencia y cuidamos de nuestros bienes.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- FEATURES / CIFRAS --}}
    <div class="features">
        <div class="features__content">
            <div class="features__item mb animated fadeInUpShort">
                <p class="features__title number" data-number="4">4</p>
                <p class="features__text">Mega granjas<br>Productoras de pollo</p>
            </div>
            <div class="features__item mb animated fadeInUpShort">
                <p class="features__title number" data-number="1">1</p>
                <p class="features__text">Laboratorio<br>de bromatología</p>
            </div>
            <div class="features__item mb animated fadeInUpShort">
                <p class="features__title number" data-number="9">9</p>
                <p class="features__text">Granjas productoras<br>de huevo</p>
            </div>
            <div class="features__item mb mb-1024 inter animated fadeInUpShort">
                <p class="features__title number" data-number="1">1</p>
                <p class="features__text">Macrobodega de Huevo</p>
            </div>
            <div class="features__item mb-1024 animated fadeInUpShort">
                <p class="features__title number" data-number="14">14</p>
                <p class="features__text">Centros de<br>distribución</p>
            </div>
            <div class="features__item mb-1024 animated fadeInUpShort">
                <p class="features__title number" data-number="1">1</p>
                <p class="features__text">Planta procesadora<br>de aves</p>
            </div>
            <div class="features__item animated fadeInUpShort">
                <p class="features__title number" data-number="1">1</p>
                <p class="features__text">Planta de alimentos</p>
            </div>
        </div>
    </div>

    <div class="about__item-line"></div>

    {{-- GRANJA / PARALLAX --}}
    <div class="granja pos-r zi-2">
        <div class="granja__bg">
            <div class="granja__scene" id="granja-scene" data-limit-y="1">
                <div class="granja__layer" data-depth="0.15">
                    <div class="granja__layer-0">
                        <img class="no-touch" src="/assets/img/about/bg-nat-fresco.jpg" alt="grupo crio">
                    </div>
                </div>
                <div class="granja__layer-1" data-depth="0.035" invert-x="false">
                    <div class="granja__logo hover__elem">
                        <div class="min-w-full text-center">
                            <img class="no-touch" src="/assets/img/about/pollo-nat-fresco.png" alt="grupo crio">
                        </div>
                    </div>
                </div>
                <div class="granja__layer-2" data-depth="0.05" invert-x="false">
                    <div class="granja__texto hover__elem"></div>
                </div>
            </div>
        </div>
    </div>

</section>
@endsection