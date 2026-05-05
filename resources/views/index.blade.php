@php
    $ip = request()->ip();
    $menu_position = 'bottom';
@endphp

@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/estilos.home.css') }}">
@endpush

@push('scripts')
    <script>
        function onTurnstileSuccess(token) {
            window.turnstileToken = token;
        }
    </script>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <script src="{{ asset('js/scripts.home.js') }}"></script>


    <script>
    document.addEventListener("DOMContentLoaded", function () {

        var modal = document.getElementById("myModal");
        if (!modal) return;

        var cuerpo = document.body;
        var navbar = document.getElementById("crioNavbar");
        var bottomBar = document.getElementById("crioBottombar");
        var btnCloseButton = document.getElementById("btnClose");

        if (sessionStorage.getItem("pageloadcount")) {
            modal.style.display = "none";
            if (cuerpo) cuerpo.style.overflowY = "visible";
        } else {
            if (navbar) navbar.style.display = "none";
            if (bottomBar) bottomBar.style.display = "none";
            if (cuerpo) cuerpo.style.overflowY = "hidden";
            modal.style.display = "block";

            function closeModal() {
                modal.style.display = "none";
                if (cuerpo) cuerpo.style.overflowY = "visible";
                if (navbar) navbar.style.display = "flex";
                if (bottomBar) bottomBar.style.display = "flex";
            }

            var span = document.getElementsByClassName("close")[0];
            if (span) span.onclick = closeModal;
            if (btnCloseButton) btnCloseButton.onclick = closeModal;
            window.onclick = function(event) {
                if (event.target == modal) closeModal();
            };

            sessionStorage.setItem("pageloadcount", "1");
        }
    });
    </script>

@endpush

@section('content')


<section class="home section">

        <div class="start__section">
        <div class="start__spacer" id="home-start-spacer"></div>
        <div class="start" id="home-start">
            <div id="start-scene" class="start__scene">
                <div class="start__bg bg-layer" data-depth="0.05">
                    <div class="start__bg-inner bg-layer__inner" id="home-start-bg">
                        <picture>
                            <source type="image/webp" media="(max-width: 768px)" srcset="/assets/img/home/start/fondo-768.webp">
                            <source type="image/jpeg" media="(max-width: 768px)" srcset="/assets/img/home/start/fondo-768.jpg">
                            <source type="image/webp" srcset="/assets/img/home/start/fondo.webp">
                            <img class="bg-layer__img" id="start-scene-bg-image" src="/assets/img/home/start/fondo.jpg" alt="Grupo Crío">
                        </picture>
                    </div>
                </div>
                <div class="start__three-left bg-layer" data-depth="0.1">
                    <div class="start__three-left-inner bg-layer__inner" >
                        <picture>
                            <source type="image/png" media="(max-width: 480px)" srcset="/assets/img/home/start/arbol-left-480.png">
                            <source type="image/png" media="(max-width: 768px)" srcset="/assets/img/home/start/arbol-left-768.png">
                            <source type="image/png" media="(max-width: 1024px)" srcset="/assets/img/home/start/arbol-left-1024.png">
                            <img class="bg-layer__img start-scene-three-image lazy" src="/assets/img/home/start/arbol-left.png" alt="Grupo Crío">
                        </picture>
                    </div>
                </div>
                <div class="start__three-right bg-layer" data-depth="0.1">
                    <div class="start__three-right-inner bg-layer__inner" >
                        <picture>
                            <source type="image/png" media="(max-width: 480px)" srcset="/assets/img/home/start/arbol-right-480.png">
                            <source type="image/png" media="(max-width: 768px)" srcset="/assets/img/home/start/arbol-right-768.png">
                            <source type="image/png" media="(max-width: 1024px)" srcset="/assets/img/home/start/arbol-right-1024.png">
                            <img class="bg-layer__img start-scene-three-image lazy" src="/assets/img/home/start/arbol-right.png" alt="Grupo Crío">
                        </picture>
                    </div>
                </div>
            </div>
            <div class="start__content" id="home-start-content">
                <div class="start__content-image__wrapper paddinImage">
                    <p class="start__content-text startSectionFont" id="start-text" >Somos expertos en frescura porque sabemos que las familias mexicanas sólo consumen la mejor calidad, nuestra misión es trabajar todos los días con el compromiso de llevar de nuestras granjas a tu hogar productos de pollo y huevo naturalmente fresco.</p>
                    <!-- <p class="start__content-text" id="start-text" style="font-size: 24px; font-style:italic;">Conoce nuestro nuevo sitio web <br><span style="font-size: 35px;font-style: normal;color: #fec525 !important;">crio.com.mx</span></p> -->
                    <!-- <img src="" alt="Grupo Crío" class="start__content-image--expertos" id="start-image"> -->
                    <picture>
                        <!-- Aqui se modifica el logo de Crio de la Start Section -->
                        <source type="image/png" media="(max-width: 640px)" srcset="/assets/img/home/start/logo-640.png">
                        <div class="borderImage">
                            <img src="/assets/img/home/start/NuevoLogoCrio1.0.png" alt="Grupo Crío Nuevo Logo" class="start__content-image" id="start-logo">
                        </div>
                    </picture>


                </div>
            </div>
            <div id="sd-container">
                <div class="arrow hide"></div>
                <div class="arrow"></div>
            </div>
        </div>


    </div>

    <div class="kitchen section-content">

        <div id="home-kitchen-scene" class="kitchen__scene" data-limit-y="1">
            <!-- <div data-depth="0.1" >
                <picture class="lazy">
                    <source type="image/webp" media="(max-width: 480px)" data-srcset="/assets/img/home/fondo-cocina-480.webp">
                    <source type="image/webp" media="(max-width: 768px)" data-srcset="/assets/img/home/fondo-cocina-768.webp">
                    <source type="image/webp" media="(max-width: 1024px)" data-srcset="/assets/img/home/fondo-cocina-1024.webp">
                    <source type="image/webp" media="(max-width: 1440px)" data-srcset="/assets/img/home/fondo-cocina-1440.webp">
                    <source type="image/jpeg" media="(max-width: 480px)" data-srcset="/assets/img/home/fondo-cocina-480.jpg">
                    <source type="image/jpeg" media="(max-width: 768px)" data-srcset="/assets/img/home/fondo-cocina-768.jpg">
                    <source type="image/jpeg" media="(max-width: 1024px)" data-srcset="/assets/img/home/fondo-cocina-1024.jpg">
                    <source type="image/jpeg" media="(max-width: 1440px)" data-srcset="/assets/img/home/fondo-cocina-1440.jpg">
                    <source data-srcset="/assets/img/home/fondo-cocina.webp" type="image/webp">
                    <source data-srcset="/assets/img/home/fondo-cocina.jpg" type="image/jpeg">
                    <img data-srcset="/assets/img/home/fondo-cocina.jpg" alt="Grupo Crío">
                </picture>
            </div> -->
        </div>

        <div class="products_plato_right" >
                <picture>
                    <source type="image/png" media="(max-width: 480px)" srcset="/assets/img/home/products/plato-left-480.png">
                    <source type="image/png" media="(max-width: 768px)" srcset="/assets/img/home/products/plato-left-768.png">
                    <source type="image/png" media="(max-width: 1024px)" srcset="/assets/img/home/products/plato-left-1024.png">
                    <img class="bg-layer__img start-scene-three-image lazy" src="/assets/img/home/products/plato-left.png" alt="plato-left">
                </picture>
            </div>

        <div class="intro container">
            <div class="intro__swiper intro__top animatedParent animateOnce" id="home-intro-top">
                <div class="swiper-container animated fadeInDown" id="swiper-intro-top">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/fold1/slide1-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/fold1/slide1-768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/fold1/slide1-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/fold1/slide1-1400.png">
                                <source data-srcset="/assets/img/home/fold1/slide1-1400.png" type="image/png">
                                <img data-srcset="/assets/img/home/fold1/slide1-1400.png" alt="Grupo Crío">
                            </picture>
                        </div>
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/fold1/slide2-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/fold1/slide2-768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/fold1/slide2-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/fold1/slide2-1400.png">
                                <source data-srcset="/assets/img/home/fold1/slide2-1400.png" type="image/png">
                                <img data-srcset="/assets/img/home/fold1/slide2-1400.png" alt="Grupo Crío">
                            </picture>
                        </div>
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/fold1/slide3-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/fold1/slide3-768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/fold1/slide3-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/fold1/slide3-1400.png">
                                <source data-srcset="/assets/img/home/fold1/slide3-1400.png" type="image/png">
                                <img data-srcset="/assets/img/home/fold1/slide3-1400.png" alt="Grupo Crío">
                            </picture>
                        </div>
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/fold1/slide4-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/fold1/slide4-768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/fold1/slide4-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/fold1/slide4-1400.png">
                                <source data-srcset="/assets/img/home/fold1/slide4-1400.png"type="image/png">
                                <img data-srcset="/assets/img/home/fold1/slide4-1400.png" alt="Grupo Crío">
                            </picture>
                        </div>
                    </div>
                    <div class="swiper-button-prev swiper-button animated growIn fast delay-1000"></div>
                    <div class="swiper-button-next swiper-button animated growIn fast delay-1250"></div>
                </div>
                <span class="intro__top-badge animated fadeIn delay-1500"></span>
            </div>
            <div class="intro__swiper intro__bottom pos-r zi-2 animatedParent animateOnce" id="home-intro-bottom">
                <div class="swiper-container min-w-full" id="swiper-intro-bottom">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide animated fadeInDownShort delay-250">
                            <div class="intro__bottom-item">
                                <a href="https://www.youtube.com/channel/UCraJ-gjJecOassuNvTRmwzw/featured" target="_blank">
                                    <picture class="lazy">
                                        <img src="/assets/img/home/fold1/recetas.png" alt="crio recetas youtube">
                                    </picture>
                                </a>
                            </div>
                        </div>
                        <div class="swiper-slide animated fadeInDownShort delay-500">
                            <a href="https://www.instagram.com/crio.mx/" target="_blank">
                                <div class="intro__bottom-item">
                                    <picture class="lazy">
                                        <img src="/assets/img/home/fold1/instagram.png" alt="instagram crio">
                                    </picture>
                                </div>
                            </a>
                        </div>
                        <div class="swiper-slide animated fadeInDownShort delay-750">
                            <a href="https://www.facebook.com/GrupoCrio/" target="_blank">
                                <div class="intro__bottom-item">
                                    <picture class="lazy">
                                        <source data-srcset="/assets/img/home/fold1/facebook.png" type="image/png">
                                        <img data-srcset="/assets/img/home/fold1/facebook.png" alt="Grupo Crío">
                                    </picture>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="swiper-button-prev swiper-button animated growIn fast delay-1250"></div>
                    <div class="swiper-button-next swiper-button animated growIn fast delay-1500"></div>
                </div>
            </div>
        </div>
        <div class="products_hoja_left" >
            <picture>
                <source type="image/png" media="(max-width: 480px)" srcset="/assets/img/home/products/hoja-left-480.png">
                <source type="image/png" media="(max-width: 768px)" srcset="/assets/img/home/products/hoja-left-768.png">
                <source type="image/png" media="(max-width: 1024px)" srcset="/assets/img/home/products/hoja-left-1024.png">
                <img class="bg-layer__img start-scene-three-image lazy" src="/assets/img/home/products/hoja-left-1024.png" alt="Grupo Crío">
            </picture>
        </div>
        <div class="products container pos-r zi-2">
            <div class="products__intro animatedParent animateOnce" id="products-intro">
                <img src="/assets/img/home/products/granja.png" alt="Grupo Crío" class="products__intro-image animated fadeInUpShort delay-500">
                <p class="products__intro-text animated fadeInUpShort delay-750">Con toda la <span>frescura</span>, traemos de la granja<br> solo los mejores productos para <span>ti</span> y <span>tu familia</span>.</p>
            </div>

            <div class="pos-r animatedParent animateOnce">
                <div class="products__top d-ib animated flipInY delay-500 floating_picture_control">
                        <picture class="lazy">
                            <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/Hoja_Doble_768.png" alt="Hoja_Doble-768">
                            <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/Hoja_Doble_1024.png" alt="Hoja_Doble-1024">
                            <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/Hoja_Doble_1400.png" alt="Hoja_Doble-1400">
                            <source type="image/png" data-srcset="/assets/img/home/products/Hoja_Doble_1400.png">
                            <img data-srcset="/assets/img/home/products/Hoja_Doble_1400.png" alt="Hoja Verde doble 256px" class="products__top-image">
                        </picture>
                </div>
                <div class="products__grid">
                    <div class="products__grid-item huevo animated fadeInLeftShort delay-750" id="seccion_huevo">
                        <a href="/productos/huevo" id="huevo_hacer_pedido">
                            <div class="products__grid-item__image-wrapper">
                                <picture class="products__grid-item__image lazy">
                                    <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/products/huevo_hacer_pedido-480.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/huevo_hacer_pedido-768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/huevo_hacer_pedido-1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/huevo_hacer_pedido-1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/huevo_hacer_pedido-1024.png">
                                    <img data-srcset="/assets/img/home/products/huevo_hacer_pedido-1024.png" alt="Grupo Crío">
                                </picture>
                                <picture class="products__grid-item__image hover lazy">
                                    <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/products/seccion-huevo_480.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/seccion-huevo_768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/seccion-huevo_1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/seccion-huevo_1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/seccion-huevo_1024.png">
                                    <img data-srcset="/assets/img/home/products/seccion-huevo_1024.png" alt="seccion-huevo_1400">
                                </picture>
                            </div>
                            <div class="products__grid-item__text-wrapper">
                                <p class="products__grid-item__title title-huevo">Huevo</p>
                                <p class="products__grid-item__description description-huevo">Fresco de granja <span>Delicioso y nutritivo</span></p>
                                <a href="/productos/pollo" class="products__grid-item__cta button red">CATÁLOGO DE PRODUCTOS</a>
                            </div>
                        </a>
                    </div>
                    <div class="products__grid-item pollo animated fadeInRightShort delay-1000 border-pollo">
                        <a href="/productos/pollo">
                            <div class="products__grid-item__image-wrapper">
                                <picture class="products__grid-item__image lazy">
                                    <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-480.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/pollo_hacer_pedido-1024.png">
                                    <img data-srcset="/assets/img/home/products/pollo_hacer_pedido-1024.png" alt="dos piezas de pollo sobre una tabla y una hoja de romero">
                                </picture>
                                <picture class="products__grid-item__image hover lazy">
                                    <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/products/seccion-pollo_480.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/seccion-pollo_768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/seccion-pollo_1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/seccion-pollo_1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/seccion-pollo_1024.png">
                                    <img data-srcset="/assets/img/home/products/seccion-pollo_1024.png" alt="Pollo en rebanadas, con pimiento morron y cebolla">
                                </picture>
                            </div>
                            <!-- <div class="products__grid-item__image-wrapper">
                                    <picture class="products__grid-item__image lazy">
                                    <source type="image/png" media="(max-width: 380px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-380.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/pollo_hacer_pedido-1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/pollo_hacer_pedido.png">
                                    <img data-srcset="/assets/img/home/products/pollo_hacer_pedido.png" alt="dos piezas de pollo sobre una tabla y una hoja de romero">
                                </picture>
                                <picture class="products__grid-item__image hover lazy">
                                    <source type="image/png" media="(max-width: 380px)" data-srcset="/assets/img/home/products/seccion-pollo_380.png">
                                    <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/products/seccion-pollo_768.png">
                                    <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/products/seccion-pollo_1024.png">
                                    <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/products/seccion-pollo_1400.png">
                                    <source type="image/png" data-srcset="/assets/img/home/products/seccion-pollo_380.png">
                                    <img data-srcset="/assets/img/home/products/seccion-pollo_380.png" alt="Pollo en rebanadas, con pimiento morron y cebolla">
                                </picture>
                            </div> -->
                            <div class="products__grid-item__text-wrapper">
                                <p class="products__grid-item__title title-pollo">Pollo</p>
                                <p class="products__grid-item__description description-pollo">Prepara deliciosas recetas <span>Naturalmente fresco.</span></p>
                                <a href="/productos/pollo" class="products__grid-item__cta button red ">CATÁLOGO DE PRODUCTOS</a>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="rapidines_background">
            <div class="rapidines container pos-r zi-2 animatedParent animateOnce">
                <div class="rapidines__top">
                    <img class="rapidines__top-image animated lightSpeedInLeft delay-500" src="/assets/img/home/rapidines/logo rapidines.svg" alt="Grupo Crío">
                </div>
            </div>

            <div class="rapidines__swiper animatedParent animateOnce">
                <div class="swiper-container animated fadeInDownShort delay-1000">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <!-- Corregir las 1024 y 768 por el borde blanco de las 3 imagenes diferentes -->
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil_768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil-1400.png">
                                <source type="image/png" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil-1400.png">
                                <img data-src="/assets/img/home/rapidines/Rapidin_Mockup_Ajo_Perejil-1400.png" alt="Ajo perejil">
                            </picture>
                        </div>
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas_768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas-1400.png">
                                <source type="image/png" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas-1400.png">
                                <img data-src="/assets/img/home/rapidines/Rapidin_Mockup_Finas_Hierbas-1400.png" alt="Finas hierbas">
                            </picture>
                        </div>
                        <div class="swiper-slide">
                            <picture class="lazy">
                                <source type="image/png" media="(max-width: 480px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon-480.png">
                                <source type="image/png" media="(max-width: 768px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon_768.png">
                                <source type="image/png" media="(max-width: 1024px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon-1024.png">
                                <source type="image/png" media="(max-width: 1400px)" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon-1400.png">
                                <source type="image/png" data-srcset="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon-1400.png">
                                <img data-src="/assets/img/home/rapidines/Rapidin_Mockup_Sabor_al_carbon-1400.png" alt="Al carbon">
                            </picture>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rapidines__bottom container pos-r animatedParent animateOnce floating_button_control">
                <div class="rapidines__cta animated growIn delay-1000">
                    <a href="/productos/pollo" class="button orange animated fadeIn go">CATÁLOGO DE PRODUCTOS</a>
                </div>
            </div>
        </div>
    </div>

    <div class="certs">

        <div class="certs__bg">
            <div class="certs__bg-video__wrapper">

                <?php if(!$is_mobile) {?>
                    <video class="certs__bg-video" id="player" muted loop autoplay playsinline>
                        <!-- <source src="/assets/video/certs.webm" type="video/webm">
                        <source src="/assets/video/certs.ogg" type="video/ogg"> -->
                        <source src="/assets/video/certs_blue.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php } else {?>
                    <picture class="lazy">
                        <!-- <source type="image/webp" data-srcset="/assets/img/home/certs/bg-mobile.webp"> -->
                        <source type="image/jpeg" data-srcset="/assets/img/home/certs/bg-mobile.jpg">
                        <img class="certs__bg-image--mobile" data-srcset="/assets/img/home/certs/bg-mobile.png" alt="bg mobile">
                    </picture>
                <?php } ?>

            </div>
            <div class="certs__bg-image__wrapper top products_hoja_right">
                <div>
                    <picture class="lazy">
                        <source type="image/png" data-srcset="/assets/img/home/products/Hoja1-1024px.png">
                        <img class="certs__bg-image" data-srcset="/assets/img/home/products/Hoja1-1024px.png" alt="Grupo Crío">
                    </picture>
                </div>
            </div>
            <div class="lazy products_hoja_left bottom_hoja_left">
                <picture>
                    <source type="image/png" media="(max-width: 480px)" srcset="/assets/img/home/products/hoja-left-480.png">
                    <source type="image/png" media="(max-width: 768px)" srcset="/assets/img/home/products/hoja-left-768.png">
                    <source type="image/png" media="(max-width: 1024px)" srcset="/assets/img/home/products/hoja-left-1024.png">
                    <img class="" src="/assets/img/home/products/hoja-left-1024.png" alt="Grupo Crío">
                </picture>
            </div>
        </div>

        <div class="certs__content animatedParent animateOnce">
            <div class="image-container">
                <div class="certs__content-top__image-wrapper left animated fadeInRightShort delay-250">
                    <img class="certs__content-top__image" src="/assets/img/home/certs/NuevoLogoCrio1.0.png" alt="Nuevo Logo Crio">
                </div>
                <div class="certs__content-top__image-wrapper right animated fadeInLeftShort delay-500">
                    <img class="certs__content-top__image" src="/assets/img/home/certs/Logo_Consejo.png" alt="Logo Consejo Agroalimentario de Yucatán">
                </div>
            </div>
            <div class="certs__content-top">
            <p class="certs__content-top__text animated fadeInDownShort container-top-textalign">Somos una empresa certificada, lo que nos  permite garantizar la calidad en cada uno de nuestros productos, desde que iniciamos con el proceso de crianza y alimentación de nuestras aves en granjas, hasta que llega a tu mesa.</p>
            </div>

            <div class="certs__content-swiper">
            <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide animated fadeInDownShort delay-750">
                            <img class="logos-size" src="/assets/img/home/certs/tif.png" alt="tif">
                        </div>
                        <div class="swiper-slide animated fadeInDownShort delay-1000">
                            <img src="/assets/img/home/certs/logo_SQF.png" alt="SQF">
                        </div>
                        <div class="swiper-slide animated fadeInDownShort delay-1250">
                            <img src="/assets/img/home/certs/Logo_Senasica.png" alt="Senasica">
                        </div>
                        <div class="swiper-slide animated fadeInDownShort delay-1500">
                            <img class="logos-size" src="/assets/img/home/certs/Logo_HACCP.png" alt="HACCP">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="about">
        <div class="about__item history animatedParent animateOnce">
            <div class="about__item-content text-right">
                <div class="about__item-info m-l-auto animated fadeInRightShort">
                    <h2 class="about__item-title">Nuestra historia</h2>
                    <p class="about__item-text">Nos respaldan más de 50 años de experiencia, siempre comprometidos en ofrecer productos avícolas de la mejor calidad para las familias mexicanas.</p>
                    <div class="about__item-cta">
                        <a href="/historia" class="button orange">Conoce más</a>
                    </div>
                </div>
                <img src="/assets/img/home/about/icon-historia.png" alt="" class="about__item-img img" id="history-icon">
            </div>
            <div class="about__item-content bg"></div>
            <!-- <div class="about__item-line"></div> -->
        </div>
        <div class="about__item somos animatedParent animateOnce">
            <div class="about__item-content bg"></div>
            <div class="about__item-content">
                <div class="about__item-info animated fadeInLeftShort">
                    <h2 class="about__item-title">Quiénes somos</h2>
                    <p class="about__item-text">Somos una empresa 100% yucateca, líder en producción de pollo y huevo en el Sureste de México, nuestro compromiso es brindar productos con calidad y frescura inigualable. Naturalmente fresco</p>
                    <div class="about__item-cta somos">
                        <a href="/quienes-somos" class="button orange">Conoce más</a>
                    </div>
                </div>
                <img src="/assets/img/home/about/icon-somos.png" alt="" class="about__item-img img" id="somos-icon">
            </div>
            <!-- <div class="about__item-line"></div> -->
        </div>
        <div class="about__item bienestar animatedParent animateOnce">
            <div class="about__item-content text-right">
                <div class="about__item-info m-l-auto animated fadeInRightShort">
                    <h2 class="about__item-title">Bienestar animal</h2>
                    <p class="about__item-text"> <span>En Grupo Crio tenemos un fuerte compromiso con el bienestar animal</span><br><br>Protegemos a nuestras aves cuidando cada detalle de proceso para que desarrollen al máximo sus comportamientos naturales.<br>Su alimentación , entorno y estado físico nos permite llevar a tu mesa productos de la más alta calidad.<br><br><span>Aves más sanas, aves más felices</span></p>
                </div>
                <img src="/assets/img/home/about/icon-bienestar.png" alt="" class="about__item-img img" id="bienestar-icon">
            </div>
            <div class="about__item-content bg"></div>
            <!-- <div class="about__item-line"></div> -->
        </div>
    </div>



    <!-- new section -->
    <div class="granja pos-r zi-2">
        <div  class="granja__bg" >
            <div class="granja__scene" id="granja-scene" data-limit-y="1">
                <div class="granja__layer" data-depth="0.15">
                    <div class="granja__layer-0">
                        <img src="/assets/img/home/granja/fondo_crio_naturalmente_fresco.png" alt="Crio Naturalmente Fresco">
                    </div>
                </div>
            </div>
            <!-- <div class="granja__bg-1">
                <img src="/assets/img/home/granja/mesa.jpg" alt="">
            </div> -->
        </div>
        <!-- <div class="about__item-line"></div> -->
    </div>

    <div class="contact">
        <div class="contact__bg <?php echo !$is_mobile ? "desktop" : "" ?> ">
            <?php if(!$is_mobile) {?>
                <div class="contact__bg-swiper">
                    <div class="swiper-container" id="home-contact-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <picture class="lazy">
                                    <source type="image/webp" media="(max-width: 480px)" data-srcset="/assets/img/home/contact/contacto-bg-1-480.webp">
                                    <source type="image/webp" media="(max-width: 768px)" data-srcset="/assets/img/home/contact/contacto-bg-1-768.webp">
                                    <source type="image/webp" media="(max-width: 1024px)" data-srcset="/assets/img/home/contact/contacto-bg-1-1024.webp">
                                    <source type="image/webp" media="(max-width: 1400px)" data-srcset="/assets/img/home/contact/contacto-bg-1-1400.webp">
                                    <source type="image/jpeg" media="(max-width: 480px)" data-srcset="/assets/img/home/contact/contacto-bg-1-480.jpg">
                                    <source type="image/jpeg" media="(max-width: 768px)" data-srcset="/assets/img/home/contact/contacto-bg-1-768.jpg">
                                    <source type="image/jpeg" media="(max-width: 1024px)" data-srcset="/assets/img/home/contact/contacto-bg-1-1024.jpg">
                                    <source type="image/jpeg" media="(max-width: 1400px)" data-srcset="/assets/img/home/contact/contacto-bg-1-1400.jpg">
                                    <source type="image/webp" data-srcset="/assets/img/home/contact/contacto-bg-1.webp">
                                    <source type="image/jpeg" data-srcset="/assets/img/home/contact/contacto-bg-1.jpg">
                                    <img data-srcset="/assets/img/home/contact/contacto-bg-1.jpg" alt="Grupo Crío">
                                </picture>
                            </div>
                            <div class="swiper-slide">
                                <picture class="lazy">
                                    <source type="image/webp" media="(max-width: 480px)" data-srcset="/assets/img/home/contact/contacto-bg-2-480.webp">
                                    <source type="image/webp" media="(max-width: 768px)" data-srcset="/assets/img/home/contact/contacto-bg-2-768.webp">
                                    <source type="image/webp" media="(max-width: 1024px)" data-srcset="/assets/img/home/contact/contacto-bg-2-1024.webp">
                                    <source type="image/webp" media="(max-width: 1400px)" data-srcset="/assets/img/home/contact/contacto-bg-2-1400.webp">
                                    <source type="image/jpeg" media="(max-width: 480px)" data-srcset="/assets/img/home/contact/contacto-bg-2-480.jpg">
                                    <source type="image/jpeg" media="(max-width: 768px)" data-srcset="/assets/img/home/contact/contacto-bg-2-768.jpg">
                                    <source type="image/jpeg" media="(max-width: 1024px)" data-srcset="/assets/img/home/contact/contacto-bg-2-1024.jpg">
                                    <source type="image/jpeg" media="(max-width: 1400px)" data-srcset="/assets/img/home/contact/contacto-bg-2-1400.jpg">
                                    <source type="image/webp" data-srcset="/assets/img/home/contact/contacto-bg-2.webp">
                                    <source type="image/jpeg" data-srcset="/assets/img/home/contact/contacto-bg-2.jpg">
                                    <img data-srcset="/assets/img/home/contact/contacto-bg-2.jpg" alt="Grupo Crío">
                                </picture>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else {?>
                <div class="contact__bg--mobile"></div>
            <?php }?>
        </div>
        <div class="contact__content animatedParent animateOnce" id="contacto">
            <div class="contact__sidebar animated fadeInUpShort delay-250">
                <div class="contact__sidebar-info">
                    <div class="contact__sidebar-info__item work">
                        <div class="contact__sidebar-info__item-icon"><span class="icon-trabajo"></span></div>
                        <div class="contact__sidebar-info__item-content">
                            <p class="contact__sidebar-info__title">¿Buscas trabajo?</p>
                            <p class="contact__sidebar-info__text">Grupo Crío te ofrece oportunidades de trabajo en diversas areas.<br><span>Forma parte del equipo.</span>
                            <p class="contact__sidebar-info__button"><span class="button orange" id="button-lb-solicitud">Envía tu currículum</span></p>
                        </div>
                    </div>
                    <div class="contact__sidebar-info__item vacancies">
                        <p class="contact__sidebar-info__title">Encuentra nuestras vacantes:</p>
                        <p class="contact__sidebar-info__text vacancy">
                            <!-- <a href="#" target="_blank"><img class="occ__img" src="/assets/img/home/contact/occ.svg" alt=""></a> -->
                            <a href="https://www.computrabajo.com.mx/grupocrio/empleos" target="_blank"><img class="ct__img" src="/assets/img/home/contact/ct.png" alt="CompuTrabajo Logo"></a>
                        </p>
                        <!-- <div id="occ-widget"></div>
                        <img src="https://jobdiscovery-widget-occ.occ.com.mx/loadspinner.gif">Cargando OCC Widget -->
                    </div>
                    <div class="contact__sidebar-info__item">
                        <p class="contact__sidebar-info__title">Horarios</p>
                        <p class="contact__sidebar-info__text">Lunes a Viernes 8:00 - 17:00</p>
                        <p class="contact__sidebar-info__text">Sabados  8:00 - 14:00</p>
                    </div>
                    <div class="contact__sidebar-social">
                        <a class="contact__sidebar-social__item contact__sidebar-info__item" href="https://es-la.facebook.com/GrupoCrio/" target="_blank">
                            <span class="icon icon-fb"></span>
                            <p class="contact__sidebar-info__title">GrupoCrio</p>
                        </a>
                        <a class="contact__sidebar-social__item contact__sidebar-info__item" href="https://www.instagram.com/crio.mx/" target="_blank">
                            <span class="icon icon-ig"></span>
                            <p class="contact__sidebar-info__title">crio.mx</p>
                        </a>
                        <a class="contact__sidebar-social__item contact__sidebar-info__item" href="https://m.me/grupocrio" target="_blank">
                            <span class="icon icon-mess"></span>
                            <p class="contact__sidebar-info__title">m.me/GrupoCrio</p>
                        </a>
                    </div>
                    <div class="contact__sidebar-info__item linea-crio text-center logo-size-lineacrio">
                        <a href="tel:529999421340">
                            <img src="/assets/img/home/contact/linea-crio.png" alt="">
                        </a>
                    </div>
                    <div class="contact__sidebar-info__item text-center">
                        <p class="contact__sidebar-info__text">Somos el Contact Center de Grupo Crio</p>
                        <p class="contact__sidebar-info__title">Con gusto te atenderemos.</p>
                    </div>
                </div>
                <div class="sidebar__container sidebar">
                    <div class="sidebar__content">
                        <h2 class="sidebar__title p-b-0"><span class="contact__icon"></span>Contacto</h2>
                        <p class="sidebar__subtitle">Tus comentarios son muy importantes para nosotros. Llena los siguientes datos:</p>
                        <form method="post" class="contact__form form" id="contact-form">
                            <fieldset>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-name"></span>
                                        <input type="text" name="name" id="name" placeholder="Nombre">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-tel"></span>
                                        <input type="tel" maxlength="10" name="tel" id="tel" placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-mail"></span>
                                        <input type="mail" name="mail" id="mail" placeholder="Mail">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <div class="select-container">
                                            <span class="form__field-image icon icon-location"></span>
                                            <select class="contact__form-input select" name="location" id="location">
                                                <option disabled selected>Ubicación</option>
                                                <option value="Aguascalientes">Aguascalientes</option>
                                                <option value="Baja California">Baja California</option>
                                                <option value="Baja California Sur">Baja California Sur</option>
                                                <option value="Campeche">Campeche</option>
                                                <option value="CDMX">CDMX</option>
                                                <option value="Chiapas">Chiapas</option>
                                                <option value="Chihuahua">Chihuahua</option>
                                                <option value="Coahuila">Coahuila</option>
                                                <option value="Colima">Colima</option>
                                                <option value="Durango">Durango</option>
                                                <option value="Estado de México">Estado de México</option>
                                                <option value="Guanajuato">Guanajuato</option>
                                                <option value="Guerrero">Guerrero</option>
                                                <option value="Hidalgo">Hidalgo</option>
                                                <option value="Jalisco">Jalisco</option>
                                                <option value="Michoacán">Michoac&aacute;n</option>
                                                <option value="Morelos">Morelos</option>
                                                <option value="Nayarit">Nayarit</option>
                                                <option value="Nuevo León">Nuevo Le&oacute;n</option>
                                                <option value="Oaxaca">Oaxaca</option>
                                                <option value="Puebla">Puebla</option>
                                                <option value="Querétaro">Quer&eacute;taro</option>
                                                <option value="Quintana Roo">Quintana Roo</option>
                                                <option value="San Luis Potosí">San Luis Potos&iacute;</option>
                                                <option value="Sinaloa">Sinaloa</option>
                                                <option value="Sonora">Sonora</option>
                                                <option value="Tabasco">Tabasco</option>
                                                <option value="Tamaulipas">Tamaulipas</option>
                                                <option value="Tlaxcala">Tlaxcala</option>
                                                <option value="Veracruz">Veracruz</option>
                                                <option value="Yucatán">Yucat&aacute;n</option>
                                                <option value="Zacatecas">Zacatecas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form__field">
                                    <label for="sendto" class="form__field-label background">Enviar a:</label>
                                    <div class="form__field-container">
                                        <div class="select-container">
                                            <select class="contact__form-input select" name="sendto" id="sendto">
                                                <option value="huevo">Venta de huevo</option>
                                                <option value="pollo">Venta de pollo</option>
                                                <option value="proveedores">Atención a proveedores</option>
                                                <option value="facturas">Facturación</option>
                                                <option value="trabajo">Bolsa de trabajo</option>
                                                <option value="quejas">Quejas y sugerencias</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form__field">
                                    <p></p>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image--align-top icon icon-msg"></span>
                                        <textarea class="contact__form-input textarea" name="message" id="message" cols="30" rows="10" placeholder="Comentarios"></textarea>
                                    </div>
                                </div>
                                <div class="form__message--error hide" id="contact-form-error">
                                    <p class="form__error">Comprueba que no eres un robot</p>
                                </div>
                                
                                <!-- Turnstile -->
                                <div class="cf-turnstile" 
                                    data-sitekey="{{ config('services.turnstile.sitekey') }}"
                                    data-callback="onTurnstileSuccess">
                                </div>
                                <!-- Turnstile cierre -->

                                <div class="form__field button-container text-right">
                                    <button type="submit" class="button orange" id="contact-form-button">Enviar</button>
                                </div>
                            </fieldset>
                        </form>
                        <div id="contact-form-success" class="hide home-contact__success">
                            <div class="form__message--success">
                                <p class="form__message-text"><span class="form__message-title">¡Gracias por tus comentarios!</span> Tu mensaje ha sido enviado</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

{{-- 
<a href="/expendios" class="expendios">
    <div class="expendios__content">
        <img src="/assets/img/home/expendios/Crio_expendio.png" alt="Crio expendio">
    </div>
</a>
--}}


</section>



<div class="lb" id="lb-solicitud">
    <div class="lb__overlay lb__close-btn"></div>
    <div class="lb__content">
        <div class="text-right lb__close lb__container"><span class="icon icon-close cursor-pointer lb__close-btn"></span></div>
        <div class="lb__inner">
            <article class="lb__main lb__container">
                <span class="icon icon-trabajo-blue"></span>
                <div class="lb__main-content">
                    <p class="lb__title">Buscas trabajo</p>
                    <p class="lb__description">Registrate y sube tu curriculum en formato PDF y forma parte del equipo crío. Escribe tus datos:</p>
                    <div class="lb__info">
                        <form class="lb__form form" method="post" id="form-solicitud" enctype="multipart/form-data">
                            @csrf
                            <fieldset>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-name"></span>
                                        <input type="text" name="name" id="name" placeholder="Nombre">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-mail"></span>
                                        <input type="mail" name="mail" id="mail" placeholder="Mail">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-tel"></span>
                                        <input type="tel" maxlength="10" name="tel" id="tel" placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <div class="select-container">
                                            <span class="form__field-image icon icon-location"></span>
                                            <select class="contact__form-input select" name="location" id="location">
                                                <option disabled selected>Ubicación</option>
                                                <option value="corporativo">Corporativo</option>
                                                <option value="macrobodega">Macrobodega</option>
                                                <option value="planta">Planta de alimentos</option>
                                                <option value="rastro">Rastro</option>
                                                <option value="tekax">Tekax</option>
                                                <option value="valladolid">Valladolid</option>
                                                <option value="cancun">Cancún</option>
                                                <option value="chetumal">Chetumal</option>
                                                <option value="cozumel">Cozumel</option>
                                                <option value="playacarmen">Playa del Carmen</option>
                                                <option value="campeche">Campeche</option>
                                                <option value="cdcarmen">Cd. del Carmen</option>
                                                <option value="escarcega">Escarcega</option>
                                                <option value="villahermosa">Villahermosa</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form__field with-image">
                                    <div class="form__field-container">
                                        <span class="form__field-image icon icon-puesto"></span>
                                        <input type="text" name="puesto" id="puesto" placeholder="Puesto">
                                    </div>
                                </div>
                                <div class="form__field file">
                                    <div class="file__info">
                                        <span class="file__icon icon icon-cv"></span>
                                        <p class="file__text">Envia tu curriculum.<br>Formato <b>PDF</b>.<br>Peso máximo <b>1MB</b>.</p>
                                    </div>
                                    <label for="file_cv" class="file__button button small">Adjuntar archivo</label>
                                    <input type="file" name="file_cv" id="file_cv" accept="application/pdf" class="hide">
                                    <p class="file__name hide" id="lb-file-name"></p>
                                </div>
                                <div id="lb-solicitud-success" class="hide home-contact__success">
                                    <div class="form__message--success">
                                        <p class="form__message-text"><span class="form__message-title">¡Tu CV ha sido enviado!</span> Gracias por ponerte en contacto con nosotros</p>
                                    </div>
                                </div>
                                <div class="lb__submit text-center">
                                    <button type="submit" class="button orange" id="lb-solicitud-submit">Enviar currículum</button>
                                </div>
                                
                            </fieldset>
                        </form>
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>


<!-- <script id="bolsa-widget" type="text/javascript" src="https://jobdiscovery-widget-occ.occ.com.mx/button-bundle.js" key="1X2c2lLPajcQM2gQnYsGFmTKEss"></script> -->

@endsection