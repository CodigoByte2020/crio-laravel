@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/estilos.historia.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/scripts.historia.js') }}"></script>
@endpush

@section('content')


<section class="historia">
    <article>
        <header class="header">
            <h1 class="header__title animated">Nuestra historia</h1>
        </header>
    </article>
    <div class="products_hoja_right_historia">
        <picture>
            <img src="/assets/img/home/products/Hoja1-1024px.png" alt="Hoja Verde" srcset="">
        </picture>
    </div>
    <div class="text-center pos-r zi-3 intro">
        <img src="/assets/img/historia/huevoHojas.png" alt="" class="intro__img">
    </div>
    <div class="timeline">
        <div class="timeline__item--right a-62 year">
            <div class="rellax with-point" data-rellax-speed="-0.4">
                <p class="timeline__anio"><span>1962</span></p>
                <div class="timeline__text">
                    <p class="timeline__title"><b>Inicia en el patio con 500 gallinas</b></p>
                    <p>Don Jorge inicia sus actividades avícolas con apenas 500 gallinas en la parte trasera de su domicilio, donde llevaba a cabo todas las tareas propias de esta actividad, cerrando el ciclo con la recolecta de huevos que finalmente llevaba a vender a las tienditas de la esquina.</p>
                </div>
            </div>
        </div>
        <div class="timeline__item a-62-1">
            <div class="timeline__image animated rellax" data-rellax-speed="0.4">
                <img src="/assets/img/historia/62-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-2">
                    <img src="/assets/img/historia/62-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item a-69 animated year">
            <div class="rellax with-point" data-rellax-speed="-0.6">
                <p class="timeline__anio"><span>1969</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Primera granja con 4 casetas.</p>
                    <p>Es en la comisaría de Caucel en las cercanías de Mérida, Yucatán donde se establecen las primeras granjas, contando con 3 naves de postura y una de crecimiento. Es la época cuando se establece la comercialización de aves vivas. Nace la figura comercial GRANJAS FERNÁNDEZ.</p>
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-69-1 d-flex">
            <div class="timeline__image animated rellax" data-rellax-speed="0.8">
                <img src="/assets/img/historia/69-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-1--reverse">
                    <img src="/assets/img/historia/69-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-83 animated year">
            <div class="rellax with-point" data-rellax-speed="0.6">
                <p class="timeline__anio"><span>1983</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se adquiere la primera planta de alimentos.</p>
                    <p>Con nuestra propia planta elaboramos alimentos balanciados con materias primas de la más alta calidad, que garantizan la salud y bienestar animal. </p>
                </div>
            </div>
        </div>
        <div class="timeline__item a-83-1 text-right">
            <div class="timeline__image animated rellax" data-rellax-speed="-0.1">
                <img src="/assets/img/historia/83-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-2">
                    <img src="/assets/img/historia/83-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item a-89 animated year">
            <div class="rellax with-point" data-rellax-speed="0.5">
                <p class="timeline__anio"><span>1989</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se adquiere la primera planta incubadora.</p>
                    <p>De esta manera logramos mayor control de calidad y mejor bienestar para nuestros pollitos.</p>
                    <img src="/assets/img/historia/89-deco.png" alt="" class="timeline__text-deco a-89-deco">
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-89-1">
            <div class="timeline__image animated rellax" data-rellax-speed="-0.3">
                <img src="/assets/img/historia/74-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-1--reverse">
                    <img src="/assets/img/historia/74-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-90 animated">
            <div class="timeline__image animated rellax with-point" data-rellax-speed="0.1">
                <p class="timeline__anio"><span>1990</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se crea la marca CRíO</p>
                    <p>Se inicia la comercialización de pollo, al igual que se crea Productora Nacional de Huevo S.A. de C.V. y Pollo Industrializado de México S.A. de C.V.</p>
                    <img src="/assets/img/historia/90-deco.png" alt="" class="timeline__text-deco a-90-deco">
                </div>
            </div>
        </div>
        <div class="timeline__item a-90-1 d-flex flex-column">
            <div class="timeline__image animated image-2 rellax" data-rellax-speed="-0.2">
                <img src="/assets/img/historia/90-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask">
                    <img src="/assets/img/historia/90-1.png" alt="grupo crio">
                </div>
            </div>
        </div>

        <div class="timeline__item a-94-2">
            <div class="timeline__image animated rellax" data-rellax-speed="-0.2">
                <img src="/assets/img/historia/94-2-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-1--reverse fast">
                    <img src="/assets/img/historia/94-2.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item a-94 animated year">
            <div class="rellax with-point" data-rellax-speed="-0.6">
                <p class="timeline__anio"><span>1994</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se construye la procesadora de aves rastro</p>
                    <p>Con la construcción de nuestra nueva planta, aseguramos la calidad total y logramos ampliar nuestro abanico de productos para satisfacer las necesidades del mercado.</p>
                    <img src="/assets/img/historia/94-deco.png" alt="" class="timeline__text-deco a-94-deco">
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-94-1 text-left">
            <div class="timeline__image animated text-left rellax" data-rellax-speed="0.4">
                <img src="/assets/img/historia/94-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask ">
                    <img src="/assets/img/historia/94-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-02 animated year">
            <div class="rellax with-point" data-rellax-speed="0.3">
                <p class="timeline__anio"><span>2002</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se adquiere la nueva planta de alimentos</p>
                    <p>Con esta nueva planta logramos mayor eficiencia y calidad en los productos alimenticios para nuestras aves, esto gracias a las nuevas tecnologías que ayudan mejorar su nutrición. También, en este mismo año, se pone en práctica como innovación la construcción de granjas elevadas y el comienzo de la automatización de la colecta.</p>
                </div>
            </div>
        </div>
        <div class="timeline__item a-02-1 text-left">
            <div class="timeline__image animated text-left rellax" data-rellax-speed="-0.4">
                <img src="/assets/img/historia/02-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-1--reverse">
                    <img src="/assets/img/historia/02-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
        <div class="timeline__item a-19 animated year">
            <div class="rellax with-point" data-rellax-speed="-0.4">
                <p class="timeline__anio"><span>2019</span></p>
                <div class="timeline__text">
                    <p class="timeline__title">Se construye la Macrobodega</p>
                    <p>GRUPO CRÍO proyecta su futuro con espíritu innovador, adoptando los avances tecnológicos que todos los días van surgiendo, para continuar ofreciendo los mejores productos a un mercado cada vez más amplio bajo los más altos estándares de calidad y con la frescura de siempre.</p>
                </div>
            </div>
        </div>
        <div class="timeline__item--right a-19-1">
            <div class="timeline__image animated rellax" data-rellax-speed="0.5">
                <img src="/assets/img/historia/95-1-ghost.png" alt="grupo crio">
                <div class="timeline__image-mask mask-1--reverse fast">
                    <img src="/assets/img/historia/95-1.png" alt="grupo crio">
                </div>
            </div>
        </div>
    </div>
    <div class="products_hoja_left_historia">
        <picture>
            <img src="/assets/img/home/products/Hoja1-1024px.png" alt="Hoja Verde" srcset="">
        </picture>
    </div>
    <div class="historia__bg">
        <div>
            <img src="/assets/img/historia/bg-2.jpg" alt="">
        </div>
    </div>
</section>
@endsection