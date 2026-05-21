@extends('layouts.app')

@section('content')
    <section class="catalogo">

        {{-- ========== HEADER / SWIPER ========== --}}
        <div class="catalogo-header">
            <div class="catalogo-swiper swiper-container pos-r" id="catalogo-swiper">
                <div class="swiper-wrapper">

                    @if ($categoria === 'pollo')
                        <div class="catalogo-swiper__slide swiper-slide slide-1 pos-r d-flex flex-align-end"
                            style="background-image: url('/assets/img/catalogo/pollo/header.jpg')">
                            <div class="catalogo-swiper__slide-text__container catalogo-container pos-a">
                                <div class="catalogo-swiper__slide-text__wrapper">
                                    <div class="catalogo-swiper__slide-text__intro d-flex">
                                        <h2 class="catalogo-swiper__slide-text--title">Los beneficios <br><span>del
                                                pollo</span></h2>
                                        <span class="icon icon-pollo"></span>
                                    </div>
                                    <p class="catalogo-swiper__slide-text--info">De todas las vitaminas y minerales que
                                        contiene el pollo la vitamina B6 te ayuda a elevar los niveles de energía y a que el
                                        cuerpo queme más calorías.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($categoria === 'huevo')
                        <div class="catalogo-swiper__slide swiper-slide slide-1 pos-r d-flex flex-align-end"
                            style="background-image: url('/assets/img/catalogo/huevo/header.jpg')">
                            <div class="catalogo-swiper__slide-text__container catalogo-container pos-a">
                                <div class="catalogo-swiper__slide-text__wrapper">
                                    <div class="catalogo-swiper__slide-text__intro d-flex">
                                        <h2 class="catalogo-swiper__slide-text--title">Los beneficios <br><span>del
                                                huevo</span></h2>
                                        <span class="icon icon-huevo"></span>
                                    </div>
                                    <p class="catalogo-swiper__slide-text--info">El huevo contiene mucha Vitamina D, la cual
                                        regula el balance del calcio en el esqueleto y en los dientes, además de eso también
                                        aporta con su dosis de calcio que previene la osteoporosis.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
                {{-- Navegación swiper comentada en el original, se preserva --}}
                {{-- <div class="swiper-button red swiper-button-prev"></div> --}}
                {{-- <div class="swiper-button red swiper-button-next"></div> --}}
            </div>
        </div>

        {{-- ========== TOOLBAR / FILTROS ========== --}}
        <div class="catalogo-toolbar" id="catalogo-toolbar">
            <div class="catalogo-container">
                <ul class="catalogo-toolbar__linklist">

                    @if ($categoria === 'pollo')
                        {{-- Dropdown móvil --}}
                        <li class="catalogo-toolbar__item toolbar-button dropdown show-mobile" id="dropdown-button">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-filter"></span></div>
                            Filtrar
                            <div class="dropdown-menu">
                                <ul class="dropdown-linklist">
                                    <li class="catalogo-toolbar__item filter" data-filter="all">
                                        <div class="catalogo-toolbar__item-image"><span class="icon icon-ver-todos"></span>
                                        </div>
                                        Ver <br>todos
                                    </li>
                                    <li class="catalogo-toolbar__item filter" data-filter="fresco">
                                        <div class="catalogo-toolbar__item-image"><span
                                                class="icon icon-pollo-fresco"></span></div>
                                        Pollo <br>fresco
                                    </li>
                                    <li class="catalogo-toolbar__item filter" data-filter="congelado">
                                        <div class="catalogo-toolbar__item-image"><span
                                                class="icon icon-pollo-congelado"></span></div>
                                        Pollo <br>congelado
                                    </li>
                                    <li class="catalogo-toolbar__item filter" data-filter="pieza">
                                        <div class="catalogo-toolbar__item-image"><span class="icon icon-por-piezas"></span>
                                        </div>
                                        Por <br>piezas
                                    </li>
                                    <li class="catalogo-toolbar__item filter" data-filter="entero">
                                        <div class="catalogo-toolbar__item-image"><span class="icon icon-entero"></span>
                                        </div>
                                        Pollo <br>entero
                                    </li>
                                </ul>
                            </div>
                        </li>
                        {{-- Filtros desktop --}}
                        <li class="catalogo-toolbar__item filter" data-filter="all">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-ver-todos"></span></div>
                            Ver <br>todos
                        </li>
                        <li class="catalogo-toolbar__item filter" data-filter="fresco">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-pollo-fresco"></span></div>
                            Pollo <br>fresco
                        </li>
                        <li class="catalogo-toolbar__item filter" data-filter="congelado">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-pollo-congelado"></span></div>
                            Pollo <br>congelado
                        </li>
                        <li class="catalogo-toolbar__item filter" data-filter="pieza">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-por-piezas"></span></div>
                            Por <br>piezas
                        </li>
                        <li class="catalogo-toolbar__item filter" data-filter="entero">
                            <div class="catalogo-toolbar__item-image"><span class="icon icon-entero"></span></div>
                            Pollo <br>entero
                        </li>
                    @else
                        <li class="show-mobile"></li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- ========== CONTENIDO PRINCIPAL ========== --}}
        <div class="catalogo-content" id="catalogo-content">
            <div class="catalogo-container d-flex flex-justify-between">

                {{-- ---- GRID DE PRODUCTOS ---- --}}
                <div class="catalogo-content__products d-flex" id="productos">
                    @foreach ($catalogo as $product)
                        @php
                            $rapidin_class = $product->rapidin === '1' ? 'rapidines' : '';
                            $hover_class = $product->hover_image === '1' ? 'hover-image' : '';
                        @endphp

                        <div class="catalogo-product lb-button {{ $hover_class }} {{ $product->subcategoria }} {{ $rapidin_class }} {{ $product->tipo }}"
                            data-desc="{{ $product->descripcion }}" data-categoria="{{ $categoria }}"
                            data-image="{{ Storage::url($product->imagen) }}" data-name="{{ $product->nombre }}"
                            data-id="{{ $product->id }}" data-type="{{ $product->tipo }}"
                            data-unidad="{{ $product->unidad }}" data-peso-pieza="{{ $product->peso_pieza }}"
                            data-peso-caja="{{ $product->peso_caja }}" data-temperatura="{{ $product->temperatura }}"
                            data-temperatura-transp="{{ $product->temperatura_transp }}">

                            <div class="catalogo-product__image-wrapper pos-r">
                                <img src="{{ Storage::url($product->imagen) }}" alt="Grupo Crío"
                                    class="catalogo-product__image">

                                @if ($hover_class === 'hover-image')
                                    <img src="{{ Storage::url($product->hover_image_path) }}" alt="Grupo Crío"
                                        class="catalogo-product__image--hover">
                                @endif

                                <div class="catalogo-product__image-label__container pos-a zi-2">
                                    <div class="catalogo-product__image-label">{{ $product->tipo }}</div>
                                </div>
                            </div>

                            <div class="catalogo-product__text">
                                <p class="catalogo-product__text--title">{{ $product->nombre }}</p>
                                <p class="catalogo-product__text--description">{{ $product->descripcion }}</p>
                                <p class="catalogo-product__text--unidades">{{ $product->unidad }}</p>
                                <div class="catalogo-product__text--button-container">
                                    <span class="button small orange">Detalle del producto</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ========== LIGHTBOX: DETALLE PRODUCTO ========== --}}
        <div class="lb" id="detalle-prod">
            <div class="lb__overlay lb__close-btn"></div>
            <div class="lb__content">
                <div class="text-right lb__close lb__container">
                    <span class="icon icon-close cursor-pointer lb__close-btn"></span>
                </div>
                <div class="lb__inner">
                    <article class="lb__main lb__container">
                        <p class="lb__title">Pierna muslo</p>
                        <p class="lb__description">Pechuga de pollo 100% natural sin tender y cuidadosamente deshuesada
                            para conservar su calidad y frescura.</p>
                        <div class="lb__info d-flex">
                            <div class="lb__info-item left">
                                <div class="lb__features">
                                    <div>
                                        <p class="lb__feature">
                                            <span class="lb__feature-icon"><span
                                                    class="icon icon-peso-pieza"></span></span>
                                            Peso por pieza: <span class="lb__feature-unidad lb__peso-pieza">250 -
                                                300g*</span>*
                                        </p>
                                        <p class="lb__feature">
                                            <span class="lb__feature-icon"><span
                                                    class="icon icon-peso-caja"></span></span>
                                            Peso por caja: <span class="lb__feature-unidad lb__peso-caja">12 - 16
                                                Kg*</span>*
                                        </p>
                                        <p class="lb__feature">
                                            <span class="lb__feature-icon"><span
                                                    class="icon categoria icon-pollo-pieza"></span></span>
                                            Cada caja contiene: <span class="lb__feature-unidad lb__unidad">30 pzas.</span>
                                        </p>
                                        <p class="lb__feature-unidad lb__aprox">* Aproximadamente</p>
                                    </div>
                                </div>
                                <div class="lb__footer">
                                    <div class="lb__tips d-flex">
                                        <div class="lb__feature-icon"><span class="icon icon-temperatura"></span></div>
                                        <div class="lb__tips-content d-flex flex-column flex-justify-center">
                                            <p class="lb__tips-head">Consérvese de <span class="lb__temperatura">-10 a
                                                    -18ºC</span></p>
                                            <p class="lb__tips-text">Transpórtese en unidades refrigeradas a una
                                                temperatura de <span class="lb__temperatura-transp"></span></p>
                                            <div class="lb__tips-icons d-flex">
                                                <span class="lb__tips-icon icon icon-gluten"></span>
                                                <span class="lb__tips-icon icon icon-hormonas"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="lb__info-item">
                                <div class="lb__swiper lb__swiper--main">
                                    <div class="swiper-container">
                                        <div class="swiper-wrapper"></div>
                                    </div>
                                    <div class="lb__label-container text-right">
                                        <div class="lb__label catalogo-product__image-label">Congelado</div>
                                    </div>
                                </div>
                                <div class="lb__swiper--thumbs">
                                    <div class="swiper-container">
                                        <div class="swiper-wrapper"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                    <div class="lb__actions lb__container">
                        <div class="lb__actions-buttons">
                            <span class="button small orange lb-button-add d-none">Agregar a carrito</span>
                            <span class="button small lb-button-update lb__close-btn d-none">Actualizar</span>
                        </div>
                        <div class="lb__tips-icons d-flex">
                            <span class="lb__tips-icon icon icon-gluten"></span>
                            <span class="lb__tips-icon icon icon-hormonas"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/estilos.catalogo.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('js/scripts.catalogo_proto.js') }}"></script>
    @endpush
@endsection
