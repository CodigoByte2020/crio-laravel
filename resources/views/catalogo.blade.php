@extends('layouts.app')

@section('content')

<section class="catalogo">

    {{-- ========== HEADER / SWIPER ========== --}}
    <div class="catalogo-header">
        <div class="catalogo-swiper swiper-container pos-r" id="catalogo-swiper">
            <div class="swiper-wrapper">

                @if($categoria === 'pollo')
                    <div class="catalogo-swiper__slide swiper-slide slide-1 pos-r d-flex flex-align-end"
                         style="background-image: url('/assets/img/catalogo/pollo/header.jpg')">
                        <div class="catalogo-swiper__slide-text__container catalogo-container pos-a">
                            <div class="catalogo-swiper__slide-text__wrapper">
                                <div class="catalogo-swiper__slide-text__intro d-flex">
                                    <h2 class="catalogo-swiper__slide-text--title">Los beneficios <br><span>del pollo</span></h2>
                                    <span class="icon icon-pollo"></span>
                                </div>
                                <p class="catalogo-swiper__slide-text--info">De todas las vitaminas y minerales que contiene el pollo la vitamina B6 te ayuda a elevar los niveles de energía y a que el cuerpo queme más calorías.</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($categoria === 'huevo')
                    <div class="catalogo-swiper__slide swiper-slide slide-1 pos-r d-flex flex-align-end"
                         style="background-image: url('/assets/img/catalogo/huevo/header.jpg')">
                        <div class="catalogo-swiper__slide-text__container catalogo-container pos-a">
                            <div class="catalogo-swiper__slide-text__wrapper">
                                <div class="catalogo-swiper__slide-text__intro d-flex">
                                    <h2 class="catalogo-swiper__slide-text--title">Los beneficios <br><span>del huevo</span></h2>
                                    <span class="icon icon-huevo"></span>
                                </div>
                                <p class="catalogo-swiper__slide-text--info">El huevo contiene mucha Vitamina D, la cual regula el balance del calcio en el esqueleto y en los dientes, además de eso también aporta con su dosis de calcio que previene la osteoporosis.</p>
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

                @if($categoria === 'pollo')
                    {{-- Dropdown móvil --}}
                    <li class="catalogo-toolbar__item toolbar-button dropdown show-mobile" id="dropdown-button">
                        <div class="catalogo-toolbar__item-image"><span class="icon icon-filter"></span></div>
                        Filtrar
                        <div class="dropdown-menu">
                            <ul class="dropdown-linklist">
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

                <li class="catalogo-toolbar__item toolbar-button pedido pedido-button-js show-mobile visible">
                    <div class="catalogo-toolbar__item-image">
                        <span class="icon icon-cart"></span>
                    </div>
                    Pedido
                </li>
            </ul>
        </div>
        <div class="tutorial__btn--toolbar tutorial__btn">
            <span class="tutorial__icon"></span>
        </div>
    </div>

    {{-- ========== CONTENIDO PRINCIPAL ========== --}}
    <div class="catalogo-content" id="catalogo-content">
        <div class="catalogo-container d-flex flex-justify-between">

            {{-- ---- GRID DE PRODUCTOS ---- --}}
            <div class="catalogo-content__products d-flex" id="productos">
                @foreach($catalogo as $product)
                    @php
                        $images       = explode(',', $product->imagen);
                        $rapidin_class = $product->rapidin == '1' ? 'rapidines' : '';
                        $hover_class   = $product->hover_image == '1' ? 'hover-image' : '';
                    @endphp

                    <div class="catalogo-product lb-button {{ $hover_class }} {{ $product->subcategoria }} {{ $rapidin_class }} {{ $product->tipo }}"
                         data-desc="{{ $product->descripcion }}"
                         data-categoria="{{ $categoria }}"
                         data-image="{{ $product->imagen }}"
                         data-name="{{ $product->nombre }}"
                         data-id="{{ $product->id }}"
                         data-type="{{ $product->tipo }}"
                         data-unidad="{{ $product->unidad }}"
                         data-peso-pieza="{{ $product->peso_pieza }}"
                         data-peso-caja="{{ $product->peso_caja }}"
                         data-temperatura="{{ $product->temperatura }}"
                         data-temperatura-transp="{{ $product->temperatura_transp }}">

                        <div class="catalogo-product__image-wrapper pos-r">
                            <img src="/assets/img/catalogo/{{ $product->id }}/{{ $images[0] }}"
                                 alt="Grupo Crío"
                                 class="catalogo-product__image">

                            @if($hover_class === 'hover-image' && count($images) > 1)
                                <img src="/assets/img/catalogo/{{ $product->id }}/{{ $images[1] }}"
                                     alt="Grupo Crío"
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
                                <span class="button small orange">Agregar a carrito</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ---- SIDEBAR / ORDER PANEL ---- --}}
            @php
                $userType       = auth()->check() ? 'user' : 'guest';
                // TODO: cuando esté migrada la auth, reemplazar con session()->get('logged') !== null
                $firstTimeClass = ''; // session()->pull('logged') ? ' first-time-logged' : ''
            @endphp

            <div class="catalogo-content__order sidebar {{ $userType }}{{ $firstTimeClass }}">
                <div class="catalogo-content__order-container sidebar__container">

                    {{-- ===== PANEL INVITADO ===== --}}
                    @guest
                        <div class="catalogo-content__order-guest">
                            <div class="catalogo-content__order-content sidebar__content">
                                <div class="catalogo-content__order-login">

                                    {{-- LOGIN --}}
                                    <div class="catalogo-content__order-login--main" id="catalogo-login">
                                        <p class="tutorial__btn-container text-right">
                                            <span class="tutorial__btn cursor-pointer">¿Cómo hacer un pedido?</span>
                                        </p>
                                        <p class="catalogo-content__order-title sidebar__title">Bienvenido<br> a la tienda Crío</p>

                                        @if(session('msg'))
                                            <div class="form__message--error">
                                                <p class="form__error">{{ session('msg') }}</p>
                                            </div>
                                        @endif

                                        <form method="POST" class="form" id="form-login" action="/api/ingresar">
                                            @csrf
                                            <input type="hidden" name="from_url" value="{{ url()->current() }}">
                                            <fieldset>
                                                <div class="form__field with-image">
                                                    <label for="form-login-email-input" class="form__field-label big">INGRESAR</label>
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-name"></span>
                                                        <input type="email" name="email" id="form-login-email-input"
                                                               placeholder="Correo electrónico" autocomplete="email">
                                                    </div>
                                                </div>
                                                <div class="form__field with-image">
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-password"></span>
                                                        <input type="password" name="password" id="form-login-password-input"
                                                               placeholder="Contraseña" autocomplete="current-password">
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="button--only-text text-right text-blue" id="form-login-button-to-recover">Olvidé mi contraseña</p>
                                                    </div>
                                                </div>
                                                <div class="form__field button-container text-center">
                                                    <button type="submit" class="form__button button orange">Iniciar sesión</button>
                                                </div>
                                            </fieldset>
                                        </form>

                                        <div class="form__footer text-center">
                                            <p>¿No tienes cuenta Crío?</p>
                                            <p class="button--only-text text-blue form-login-button-to-register">Crear una cuenta</p>
                                        </div>
                                    </div>

                                    {{-- RECUPERAR CONTRASEÑA --}}
                                    <div class="catalogo-content__order-login--recover hide" id="catalogo-recover">
                                        <div class="text-right">
                                            <span id="recover-button-close" class="icon icon-close cursor-pointer"></span>
                                        </div>
                                        <p class="sidebar__title sidebar__title--with-subtitle">Recuperar<br> tu cuenta</p>
                                        <form class="form" id="form-recover">
                                            @csrf
                                            <fieldset>
                                                <div id="form-recover-step-1">
                                                    <p class="sidebar__subtitle">Podemos ayudarte a restablecer tu contraseña. Escribe tu correo electrónico y sigue las instrucciones siguientes.</p>
                                                    <div class="form__field with-image">
                                                        <div class="form__field-container">
                                                            <span class="form__field-image icon icon-name"></span>
                                                            <input type="email" name="email" required
                                                                   id="form-recover-email-input"
                                                                   placeholder="Correo electrónico" autocomplete="email">
                                                        </div>
                                                        <label for="form-recover-email-input" class="error hide" id="form-recover-email-label-error">Email inválido</label>
                                                    </div>
                                                    <div class="form__field button-container text-right">
                                                        <span class="button orange" id="form-recover-button-to-step-2">Siguiente</span>
                                                    </div>
                                                </div>
                                                <div id="form-recover-step-2" class="hide">
                                                    <p class="sidebar__subtitle">Comprueba tu correo electrónico</p>
                                                    <div class="form__message--error hide" id="form-recover-error">
                                                        <p class="form__message-text">Este correo electrónico no está registrado</p>
                                                    </div>
                                                    <p id="form-recover-email-text" class="form__field-label big form-recover-email-text">[Correo electrónico]</p>
                                                    <div class="form__field button-container text-right">
                                                        <span class="button" id="form-recover-button-to-step-1">Volver</span>
                                                        <button type="submit" class="button orange" id="form-recover-button-submit">Siguiente</button>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                        <div class="hide" id="form-recover-success">
                                            <div class="form__message--success">
                                                <p class="form__message-text">
                                                    <span class="form__message-title">¡Tu solicitud se ha enviado con éxito!</span>
                                                    Se ha enviado un correo electrónico a <span class="form-recover-email-text"></span> con las instrucciones para acceder nuevamente a tu cuenta.
                                                </p>
                                            </div>
                                            <div class="button-container text-center">
                                                <span class="button" id="form-recover-button-to-login">Volver</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- REGISTRO --}}
                                    <div class="catalogo-content__order-login--register hide" id="catalogo-register">
                                        <div class="text-right">
                                            <span class="icon icon-close cursor-pointer" id="register-button-close"></span>
                                        </div>
                                        <p class="sidebar__title">Crear<br> tu cuenta</p>
                                        <form method="POST" class="form" id="form-register" action="/api/nuevo-usuario">
                                            @csrf
                                            <input type="hidden" name="from_url" value="{{ url()->current() }}">
                                            <fieldset>
                                                <div class="form__field with-image">
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-name"></span>
                                                        <input type="text" name="name" required id="form-register-name-input"
                                                               placeholder="Nombre completo" autocomplete="name">
                                                    </div>
                                                </div>
                                                <div class="form__field with-image">
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-mail"></span>
                                                        <input type="email" name="email" required id="form-register-email-input"
                                                               placeholder="Correo electrónico" autocomplete="email">
                                                    </div>
                                                </div>
                                                <div class="form__field with-image">
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-password"></span>
                                                        <input type="password" name="password" required id="form-register-password-input"
                                                               placeholder="Contraseña (mínimo 6 caracteres)" autocomplete="new-password">
                                                    </div>
                                                </div>
                                                <div class="form__field with-image">
                                                    <div class="form__field-container">
                                                        <span class="form__field-image icon icon-password"></span>
                                                        <input type="password" name="repassword" required id="form-register-repassword-input"
                                                               placeholder="Confirmar contraseña" autocomplete="new-password">
                                                    </div>
                                                </div>
                                                <div class="form__field button-container text-center">
                                                    <button type="submit" class="form__button button orange">Crear tu cuenta</button>
                                                </div>
                                            </fieldset>
                                        </form>
                                        <div class="form__footer text-center">
                                            <p>Al crear una cuenta, aceptas los
                                                <a href="{{ url('/terminos-de-uso') }}" target="_blank" class="button--only-text text-blue">Términos y condiciones</a>
                                                y el
                                                <a href="{{ url('/aviso-de-privacidad') }}" target="_blank" class="button--only-text text-blue">Aviso de Privacidad</a>
                                                de la Tienda Crío.
                                            </p>
                                            <hr class="catalogo-content__order-divisor">
                                            <p>¿Ya tienes cuenta Crío?</p>
                                            <p class="button--only-text text-blue" id="form-register-button-to-login">Iniciar sesión</p>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- CARRITO (invitado — solo visual, sin acción real) --}}
                            <div class="catalogo-content__order-cart" id="catalogo-cart">
                                <div class="catalogo-content__order-header">
                                    <p class="catalogo-content__order-header__text"><span class="icon icon-cart"></span>MI CARRITO</p>
                                </div>
                                <div class="catalogo-content__order-content sidebar__content p-b-0">
                                    <div class="catalogo-content__order-products">
                                        @if($cart)
                                            @foreach($cart as $prod)
                                                @php
                                                    $firstImage = explode(',', $prod['image'])[0];
                                                    $sep        = strrpos($firstImage, '.');
                                                    $imgThumb   = substr($firstImage, 0, $sep) . '_thumb' . substr($firstImage, $sep);
                                                @endphp
                                                <div class="catalogo-content__order-products__item" data-id="{{ $prod['id'] }}">
                                                    <div class="catalogo-content__order-products__item-content">
                                                        <div class="catalogo-content__order-products__item-image-container lb-button"
                                                             data-desc="{{ $prod['descripcion'] }}"
                                                             data-categoria="{{ $prod['category'] }}"
                                                             data-image="{{ $prod['image'] }}"
                                                             data-name="{{ $prod['name'] }}"
                                                             data-id="{{ $prod['id'] }}"
                                                             data-type="{{ $prod['tipo'] }}"
                                                             data-unidad="{{ $prod['unidad'] }}"
                                                             data-peso-pieza="{{ $prod['peso_pieza'] }}"
                                                             data-peso-caja="{{ $prod['peso_caja'] }}"
                                                             data-temperatura="{{ $prod['temperatura'] }}"
                                                             data-temperatura-transp="{{ $prod['temperatura_transp'] }}">
                                                            <img src="/assets/img/catalogo/{{ $prod['id'] }}/{{ $imgThumb }}"
                                                                 alt="Grupo Crío"
                                                                 class="catalogo-content__order-products__item-image">
                                                        </div>
                                                        <div class="catalogo-content__order-products__item-info">
                                                            <div class="catalogo-content__order-products__item-top">
                                                                <p class="catalogo-content__order-products__item-title lb-button"
                                                                   data-desc="{{ $prod['descripcion'] }}"
                                                                   data-categoria="{{ $prod['category'] }}"
                                                                   data-image="{{ $prod['image'] }}"
                                                                   data-name="{{ $prod['name'] }}"
                                                                   data-id="{{ $prod['id'] }}"
                                                                   data-type="{{ $prod['tipo'] }}"
                                                                   data-unidad="{{ $prod['unidad'] }}"
                                                                   data-peso-pieza="{{ $prod['peso_pieza'] }}"
                                                                   data-peso-caja="{{ $prod['peso_caja'] }}"
                                                                   data-temperatura="{{ $prod['temperatura'] }}"
                                                                   data-temperatura-transp="{{ $prod['temperatura_transp'] }}">
                                                                    {{ $prod['name'] }}
                                                                </p>
                                                                <div class="catalogo-content__order-products__item-remove cursor-pointer"
                                                                     data-id="{{ $prod['id'] }}">
                                                                    <span class="icon icon-remove-gray"></span>
                                                                </div>
                                                            </div>
                                                            <div class="catalogo-content__order-products__item-bottom">
                                                                <p class="catalogo-content__order-products__item-bottom-text">{{ $prod['unidad'] }}</p>
                                                                <div class="catalogo-content__order-products__item-controls">
                                                                    <div class="catalogo-content__order-products__item-control cursor-pointer"
                                                                         data-action="minus" data-id="{{ $prod['id'] }}">
                                                                        <span class="icon icon-minus"></span>
                                                                    </div>
                                                                    <input class="catalogo-content__order-products__item-controls-input"
                                                                           type="number" name="qty"
                                                                           id="product-{{ $prod['id'] }}-qty"
                                                                           value="{{ $prod['qty'] }}">
                                                                    <div class="catalogo-content__order-products__item-control cursor-pointer"
                                                                         data-action="plus" data-id="{{ $prod['id'] }}">
                                                                        <span class="icon icon-plus"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="catalogo-content__order-divisor extra-big">
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="catalogo-content__order-cart--empty catalogo-content__order-empty-text text-center">
                                        <p><span class="button--only-text text-blue form-login-button-to-register">Crea tu cuenta Crío</span><br> para realizar un pedido</p>
                                    </div>
                                    <form action="" class="catalogo-content__order-form catalogo-form hide">
                                        <div class="button-container text-center">
                                            <button type="submit" class="catalogo-form__button button orange">Hacer pedido</button>
                                        </div>
                                    </form>
                                    <div class="catalogo-content__order-success hide">
                                        <p class="catalogo-content__order-success__text">
                                            <span>¡Gracias por tu pedido!</span>
                                            En breve un asesor se pondrá en contacto contigo
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @endguest
                    {{-- ===== PANEL USUARIO AUTENTICADO ===== --}}
                    @auth
                        <div class="catalogo-content__order-user">
                            <div class="catalogo-content__order-user__profile">
                                <div class="catalogo-content__order-user__profile-header">
                                    <div class="text-right pos-r zi-2">
                                        <a href="/api/salir"><span class="icon icon-logout"></span></a>
                                    </div>
                                    <div class="catalogo-content__order-user__profile-header__content d-flex flex-align-center">
                                        <div class="catalogo-content__order-user__profile-header__photo">
                                            <div class="catalogo-content__order-user__profile-header__photo-wrapper">
                                                <p class="catalogo-content__order-user__profile-header__photo-text">
                                                    {{ substr(auth()->user()->name, 0, 1) }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="catalogo-content__order-user__profile-header__info">
                                            <p class="catalogo-content__order-user__profile-header__info-name">
                                                {{ auth()->user()->name }}
                                            </p>
                                            <p class="catalogo-content__order-user__profile-header__info-location cursor-pointer"
                                               data-user="profile-edit">Editar perfil</p>
                                        </div>
                                    </div>
                                    <div class="catalogo-content__order-user__tutorial">
                                        <span class="catalogo-content__order-user__tutorial-btn tutorial__btn">¿Cómo hacer un pedido?</span>
                                    </div>
                                    <hr class="catalogo-content__order-divisor white m-b-0">
                                    <div class="catalogo-content__order-user__profile-header__toolbar catalogo-toolbar no-bg">
                                        <ul class="catalogo-toolbar__linklist flex-justify-between p-l-0">
                                            <li class="catalogo-toolbar__item show-mobile user-data text-white" data-user="profile-addresses">
                                                <div class="catalogo-toolbar__item-image"><span class="icon icon-locations"></span></div>
                                                <p class="catalogo-toolbar__item-text"><span>Mis</span> direcciones</p>
                                            </li>
                                            <li class="catalogo-toolbar__item show-mobile user-data text-white" data-user="profile-orders">
                                                <div class="catalogo-toolbar__item-image"><span class="icon icon-orders"></span></div>
                                                <p class="catalogo-toolbar__item-text"><span>Mis</span> pedidos</p>
                                            </li>
                                            <li class="catalogo-toolbar__item show-mobile user-data text-white active" data-user="catalogo-cart">
                                                <div class="catalogo-toolbar__item-image"><span class="icon icon-cart-white"></span></div>
                                                <p class="catalogo-toolbar__item-text"><span>Mi</span> carrito</p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="catalogo-content__order-user__content">

                                {{-- CARRITO (usuario) --}}
                                <div class="catalogo-content__order-user__content-item cart" id="catalogo-cart">
                                    @php $hasCart = $cart ? 'hide' : 'show'; @endphp
                                    <div class="catalogo-content__order-empty-text text-center {{ $hasCart }}" id="catalogo-cart-empty-section">
                                        <p>Agrega productos para hacer un pedido</p>
                                    </div>

                                    <form class="catalogo-content__order-form form" id="catalogo-cart-form">
                                        @csrf
                                        <div class="catalogo-content__order-user__content-item__header hide" id="catalogo-cart-confirm-header">
                                            <hr class="catalogo-content__order-divisor small">
                                        </div>

                                        <div class="catalogo-content__order-products" id="catalogo-cart-step-1">
                                            @if($cart)
                                                @foreach($cart as $prod)
                                                    @php
                                                        $firstImage = explode(',', $prod['image'])[0];
                                                        $sep        = strrpos($firstImage, '.');
                                                        $imgThumb   = substr($firstImage, 0, $sep) . '_thumb' . substr($firstImage, $sep);
                                                    @endphp
                                                    <div class="catalogo-content__order-products__item" data-id="{{ $prod['id'] }}">
                                                        <div class="catalogo-content__order-products__item-content">
                                                            <div class="catalogo-content__order-products__item-image-container lb-button"
                                                                 data-desc="{{ $prod['descripcion'] }}"
                                                                 data-categoria="{{ $prod['category'] }}"
                                                                 data-image="{{ $prod['image'] }}"
                                                                 data-name="{{ $prod['name'] }}"
                                                                 data-id="{{ $prod['id'] }}"
                                                                 data-type="{{ $prod['tipo'] }}"
                                                                 data-unidad="{{ $prod['unidad'] }}"
                                                                 data-peso-pieza="{{ $prod['peso_pieza'] }}"
                                                                 data-peso-caja="{{ $prod['peso_caja'] }}"
                                                                 data-temperatura="{{ $prod['temperatura'] }}"
                                                                 data-temperatura-transp="{{ $prod['temperatura_transp'] }}">
                                                                <img src="/assets/img/catalogo/{{ $prod['id'] }}/{{ $imgThumb }}"
                                                                     alt="Grupo Crío"
                                                                     class="catalogo-content__order-products__item-image">
                                                            </div>
                                                            <div class="catalogo-content__order-products__item-info">
                                                                <div class="catalogo-content__order-products__item-top">
                                                                    <p class="catalogo-content__order-products__item-title lb-button"
                                                                       data-desc="{{ $prod['descripcion'] }}"
                                                                       data-categoria="{{ $prod['category'] }}"
                                                                       data-image="{{ $prod['image'] }}"
                                                                       data-name="{{ $prod['name'] }}"
                                                                       data-id="{{ $prod['id'] }}"
                                                                       data-type="{{ $prod['tipo'] }}"
                                                                       data-unidad="{{ $prod['unidad'] }}"
                                                                       data-peso-pieza="{{ $prod['peso_pieza'] }}"
                                                                       data-peso-caja="{{ $prod['peso_caja'] }}"
                                                                       data-temperatura="{{ $prod['temperatura'] }}"
                                                                       data-temperatura-transp="{{ $prod['temperatura_transp'] }}">
                                                                        {{ $prod['name'] }}
                                                                    </p>
                                                                    <div class="catalogo-content__order-products__item-remove cursor-pointer"
                                                                         data-id="{{ $prod['id'] }}">
                                                                        <span class="icon icon-remove-gray"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="catalogo-content__order-products__item-bottom">
                                                                    <p class="catalogo-content__order-products__item-bottom-text">{{ $prod['unidad'] }}</p>
                                                                    <div class="catalogo-content__order-products__item-controls">
                                                                        <div class="catalogo-content__order-products__item-control cursor-pointer"
                                                                             data-action="minus" data-id="{{ $prod['id'] }}">
                                                                            <span class="icon icon-minus"></span>
                                                                        </div>
                                                                        <input class="catalogo-content__order-products__item-controls-input"
                                                                               type="number" name="qty"
                                                                               id="product-{{ $prod['id'] }}-qty"
                                                                               value="{{ $prod['qty'] }}"
                                                                               disabled>
                                                                        <div class="catalogo-content__order-products__item-control cursor-pointer"
                                                                             data-action="plus" data-id="{{ $prod['id'] }}">
                                                                            <span class="icon icon-plus"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="catalogo-content__order-divisor extra-big">
                                                    </div>
                                                @endforeach
                                            @endif

                                            <div class="button-container margin-top text-center">
                                                @if($cart && $userAddresses)
                                                    <span class="button orange cursor-pointer" id="catalogo-cart-button-to-step-2" data-action="select_address">Siguiente</span>
                                                @elseif($cart && !$userAddresses)
                                                    <span class="button orange cursor-pointer" id="catalogo-cart-button-to-step-2" data-action="new_address">Siguiente</span>
                                                @elseif($userAddresses)
                                                    <span class="button orange cursor-pointer hide" id="catalogo-cart-button-to-step-2" data-action="select_address">Siguiente</span>
                                                @else
                                                    <span class="button orange cursor-pointer hide" id="catalogo-cart-button-to-step-2" data-action="new_address">Siguiente</span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- PASO 2: SELECCIONAR DIRECCIÓN --}}
                                        <div class="catalogo-content__order-addresses hide" id="catalogo-cart-step-2">
                                            <div class="catalogo-content__order-user__content-item__header">
                                                <div class="d-flex flex-justify-between flex-align-end">
                                                    <p class="catalogo-content__order-user__content-item__header-text">Seleccionar dirección</p>
                                                    <div class="catalogo-content__order-user__content-item__header-cta btn-new-address" data-action="add">
                                                        <span class="icon icon-new-location"></span>
                                                        <p class="catalogo-content__order-user__content-item__header-cta__text"><span>Agregar</span> dirección</p>
                                                    </div>
                                                </div>
                                                <hr class="catalogo-content__order-divisor small">
                                            </div>
                                            <div class="catalogo-content__order-addresses__container">
                                                <div class="select-container">
                                                    <select name="address" id="catalogo-cart-select-address">
                                                        @if($userAddresses)
                                                            @foreach($userAddresses as $address)
                                                                <option value="{{ $address->id }}" {{ $address->active == 1 ? 'selected' : '' }}>
                                                                    {{ $address->nombre }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                                <p class="catalogo-content__order-addresses__advice">
                                                    <em>Los pedidos fuera de la península están sujetos a disponibilidad con el vendedor</em>
                                                </p>
                                            </div>
                                            <div class="button-container margin-top text-center">
                                                <span class="button orange cursor-pointer" id="catalogo-cart-button-to-confirm">Siguiente</span>
                                            </div>
                                        </div>

                                        <div class="button-container margin-top text-center">
                                            <span class="catalogo-form__button button orange hide" id="catalogo-cart-confirm-button">Siguiente</span>
                                        </div>
                                    </form>

                                    <div class="catalogo-content__order-success__container hide" id="catalogo-cart-form-success">
                                        <div class="catalogo-content__order-success">
                                            <p class="catalogo-content__order-success__text">
                                                <span>¡Gracias por tu pedido!</span><br><br>
                                                En breve un asesor se pondrá en contacto contigo para confirmar tu pedido
                                            </p>
                                        </div>
                                        <div class="catalogo-content__order-success__button button-container text-center">
                                            <span class="button btn-profile-orders">Ver pedidos</span>
                                        </div>
                                        <div class="catalogo-content__order-success__button button-container text-center">
                                            <span class="button--only-text blue btn-new-order">Hacer otro pedido</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- MIS DIRECCIONES --}}
                                <div class="catalogo-content__order-user__content-item addresses hide" id="profile-addresses">
                                    <div class="catalogo-content__order-user__content-item__header">
                                        <div class="d-flex flex-justify-between flex-align-end">
                                            <p class="catalogo-content__order-user__content-item__header-text">Mis direcciones</p>
                                            <div class="catalogo-content__order-user__content-item__header-cta btn-new-address" data-action="add">
                                                <span class="icon icon-new-location"></span>
                                                <p class="catalogo-content__order-user__content-item__header-cta__text"><span>Agregar</span> dirección</p>
                                            </div>
                                        </div>
                                        <hr class="catalogo-content__order-divisor small">
                                    </div>

                                    <div id="address-container">
                                        @if($userAddresses)
                                            @foreach($userAddresses as $address)
                                                <div class="catalogo-content__order-user__content-info address" id="address-id-{{ $address->id }}">
                                                    <div class="catalogo-content__order-user__content-info__body catalogo-content__order-user__content-info__container">
                                                        <p class="catalogo-content__order-user__content-info__title">{{ $address->nombre }}</p>
                                                        <p class="catalogo-content__order-user__content-info__subtitle" data-address-city-state>
                                                            {{ $address->ciudad }}, {{ $address->estado }}
                                                        </p>
                                                        <div class="catalogo-content__order-user__content-info__content">
                                                            <p data-address-address>
                                                                {{ $address->direccion }}<br>
                                                                Col. {{ $address->colonia }} CP {{ $address->cp }}
                                                            </p>
                                                            <p data-address-contact><span>Contacto:</span> {{ $address->contacto }}</p>
                                                            <p data-address-tel><span>Teléfono:</span> {{ $address->tel }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="catalogo-content__order-user__content-info__footer catalogo-content__order-user__content-info__container">
                                                        <div class="catalogo-content__order-user__content-info__footer-controls text-blue">
                                                            <div class="catalogo-content__order-user__content-info__footer-controls--crud">
                                                                <span class="catalogo-content__order-user__content-info__footer-control--crud btn-edit-order"
                                                                      data-action="edit" data-id="{{ $address->id }}">Editar</span>
                                                                /
                                                                <span class="catalogo-content__order-user__content-info__footer-control--crud btn-remove-address"
                                                                      data-id="{{ $address->id }}">Eliminar</span>
                                                            </div>
                                                            <div class="catalogo-content__order-user__content-info__footer-controls--default">
                                                                <div class="d-flex flex-align-center">
                                                                    <input class="catalogo-content__order-user__content-info__footer-control--default"
                                                                           type="checkbox" name="default"
                                                                           id="default-{{ $address->id }}"
                                                                           data-id="{{ $address->id }}"
                                                                           value="address-id-encoded"
                                                                           {{ $address->active == 1 ? 'checked' : '' }}>
                                                                    <label class="catalogo-content__order-user__content-info__footer-control--default"
                                                                           for="default-{{ $address->id }}">Dirección<br>predeterminada</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    @php $emptyAddressClass = $userAddresses ? 'hide' : 'show'; @endphp
                                    <div class="catalogo-content__order-cart--empty empty-address-msg catalogo-content__order-empty-text text-center {{ $emptyAddressClass }}">
                                        <p>Aún no tienes direcciones registradas</p>
                                        <p class="catalogo-content__order-empty-button text-brand btn-new-address cursor-pointer" data-action="add">Agrega una dirección</p>
                                    </div>
                                </div>

                                {{-- MIS PEDIDOS --}}
                                <div class="catalogo-content__order-user__content-item orders hide" id="profile-orders">
                                    <div class="catalogo-content__order-user__content-item__header">
                                        <div class="d-flex flex-justify-between flex-align-end">
                                            <p class="catalogo-content__order-user__content-item__header-text">Mis pedidos</p>
                                            <div class="catalogo-content__order-user__content-item__header-cta" id="btn-new-order">
                                                <span class="icon icon-new-order"></span>
                                                <p class="catalogo-content__order-user__content-item__header-cta__text"><span>Crear</span> pedido</p>
                                            </div>
                                        </div>
                                        <hr class="catalogo-content__order-divisor small">
                                    </div>
                                    <div id="orders-container">
                                        @if($userOrders)
                                            @foreach($userOrders as $order)
                                                <div class="catalogo-content__order-user__content-info">
                                                    <div class="catalogo-content__order-user__content-info__body catalogo-content__order-user__content-info__container">
                                                        <p class="catalogo-content__order-user__content-info__title">Pedido #{{ $order->codigo }}</p>
                                                        <p class="catalogo-content__order-user__content-info__subtitle">Enviar a: {{ $order->nombre_direccion }}</p>
                                                        <p class="catalogo-content__order-user__content-info__subtitle">Fecha: {{ $order->fecha }}</p>
                                                        <div class="catalogo-content__order-user__content-info__content">
                                                            <p><span>Dirección:</span> {{ $order->pedido_direccion }}</p>
                                                            <p><span>Contacto:</span> {{ $order->nombre_contacto }}</p>
                                                            <p><span>Teléfono:</span> {{ $order->tel_contacto }}</p>
                                                            <p><span>Status:</span> {{ ucfirst(rawurldecode($order->status)) }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                                {{-- EDITAR PERFIL --}}
                                <div class="catalogo-content__order-user__content-item edit-profile hide" id="profile-edit">
                                    <div class="text-right">
                                        <span id="profile-edit-button-close" class="icon icon-close cursor-pointer"></span>
                                    </div>
                                    <div class="catalogo-content__order-user__content-item__header">
                                        <div class="d-flex flex-justify-between flex-align-end">
                                            <p class="catalogo-content__order-user__content-item__header-text">Editar perfil</p>
                                        </div>
                                        <hr class="catalogo-content__order-divisor small">
                                    </div>
                                    <form method="POST" class="form margin-top" id="form-edit-profile" action="/api/editar-perfil">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="from_url" value="{{ url()->current() }}">
                                        <fieldset>
                                            <div class="form__field">
                                                <label for="form-edit-profile-name-input" class="form__field-label">Nombre completo</label>
                                                <input type="text" name="name" required id="form-edit-profile-name-input"
                                                       autocomplete="name" value="{{ auth()->user()->name }}">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-edit-profile-email-input" class="form__field-label">Correo electrónico</label>
                                                <input type="email" name="email" required id="form-edit-profile-email-input"
                                                       autocomplete="email" value="{{ auth()->user()->email }}">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-edit-profile-tel-input" class="form__field-label">Teléfono</label>
                                                {{-- TODO: agregar columna 'tel' al modelo User si no existe --}}
                                                <input type="tel" name="tel" required id="form-edit-profile-tel-input"
                                                       autocomplete="tel" value="{{ auth()->user()->tel ?? '' }}">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-edit-profile-pass-input" class="form__field-label">Contraseña</label>
                                                <input type="password" name="password" id="form-edit-profile-pass-input"
                                                       autocomplete="new-password" placeholder="Dejar en blanco para no cambiar">
                                            </div>
                                            <div class="form__field button-container margin-top text-center">
                                                <button type="submit" class="form__button button orange">Guardar cambios</button>
                                            </div>
                                        </fieldset>
                                    </form>
                                </div>

                                {{-- FORM NUEVA / EDITAR DIRECCIÓN --}}
                                <div class="catalogo-content__order-user__content-item edit-profile hide" id="address-data">
                                    <div class="text-right">
                                        <span id="address-data-button-close" class="icon icon-close cursor-pointer"></span>
                                    </div>
                                    <div class="catalogo-content__order-user__content-item__header">
                                        <div class="d-flex flex-justify-between flex-align-end">
                                            <p class="catalogo-content__order-user__content-item__header-text new" id="address-data-text-new">Nueva dirección</p>
                                            <p class="catalogo-content__order-user__content-item__header-text edit hide" id="address-data-text-edit">Editar dirección</p>
                                        </div>
                                        <hr class="catalogo-content__order-divisor small">
                                        <p>Detalla la dirección a la que se entregará tu pedido</p>
                                    </div>
                                    <form class="form margin-top" id="form-address-data" method="post">
                                        @csrf
                                        <fieldset>
                                            <div class="form__field">
                                                <label for="form-address-data-name" class="form__field-label">Nombre de la dirección</label>
                                                <input type="text" name="nombre" required id="form-address-data-name">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-name-contact" class="form__field-label">Nombre de contacto</label>
                                                <input type="text" name="nombre_contacto" required id="form-address-data-name-contact">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-tel" class="form__field-label">Teléfono de contacto</label>
                                                <input type="tel" name="tel" required id="form-address-data-tel">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-estado" class="form__field-label">Estado</label>
                                                <div class="select-container">
                                                    <select name="estado" id="form-address-data-estado">
                                                        <option value="Campeche">Campeche</option>
                                                        <option value="Quintana Roo">Quintana Roo</option>
                                                        <option value="Yucatán">Yucatán</option>
                                                        <option value="otro">Otro</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form__field otro-edo hide" id="otro-edo">
                                                <label for="form-address-data-otro" class="form__field-label">Selecciona el estado donde vives</label>
                                                <div class="select-container">
                                                    <select name="otro_estado" id="form-address-data-otro">
                                                        @foreach(['Aguascalientes','Baja California','Baja California Sur','CDMX','Chiapas','Chihuahua','Coahuila','Colima','Durango','Estado de México','Guanajuato','Guerrero','Hidalgo','Jalisco','Michoacán','Morelos','Nayarit','Nuevo León','Oaxaca','Puebla','Querétaro','San Luis Potosí','Sinaloa','Sonora','Tabasco','Tamaulipas','Tlaxcala','Veracruz','Zacatecas'] as $estado)
                                                            <option value="{{ $estado }}">{{ $estado }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <p><b><em>Los envíos a otros estados están sujetos a disponibilidad</em></b></p>
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-cp" class="form__field-label">Código postal</label>
                                                <input type="tel" name="cp" id="form-address-data-cp" maxlength="5">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-ciudad" class="form__field-label">Ciudad</label>
                                                <input type="text" name="ciudad" required id="form-address-data-ciudad">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-col" class="form__field-label">Colonia</label>
                                                <input type="text" name="col" required id="form-address-data-col">
                                            </div>
                                            <div class="form__field">
                                                <label for="form-address-data-address" class="form__field-label">Dirección</label>
                                                <input type="text" name="direccion" required id="form-address-data-address">
                                            </div>
                                            <div class="form__row form__row--col-2">
                                                <div class="form__field">
                                                    <label for="form-address-data-address-num-ext" class="form__field-label">Número exterior</label>
                                                    <input type="text" name="direccion_num_ext" required id="form-address-data-address-num-ext">
                                                </div>
                                                <div class="form__field">
                                                    <label for="form-address-data-address-num-int" class="form__field-label">Número interior</label>
                                                    <input type="text" name="direccion_num_int" id="form-address-data-address-num-int" placeholder="Opcional">
                                                </div>
                                            </div>
                                            <div class="form__field button-container margin-top text-center">
                                                <button type="submit" class="form__button button orange" id="form-address-data-button" data-action="">Guardar cambios</button>
                                            </div>
                                        </fieldset>
                                    </form>
                                </div>

                            </div>{{-- /catalogo-content__order-user__content --}}
                        </div>{{-- /catalogo-content__order-user --}}
                    @endauth

                    {{-- CONTACTO (siempre visible al fondo) --}}
                    <div class="catalogo-content__order-content">
                        <hr class="catalogo-content__order-divisor">
                        <div class="catalogo-content__contact">
                            <p class="catalogo-content__contact-text">
                                Somos el contact center de Grupo Crío <span>Con gusto te atenderemos</span>
                            </p>
                            <div class="catalogo-content__contact-image__wrapper text-center">
                                <a href="tel:9999421340">
                                    <img src="/assets/img/catalogo/linea-crio.png" alt="Grupo Crío" class="catalogo-content__contact-image">
                                </a>
                            </div>
                        </div>
                    </div>

                </div>{{-- /catalogo-content__order-container --}}
            </div>{{-- /catalogo-content__order --}}

            <div>
                <img src="/assets/img/catalogo/Hoja2.png" alt="Grupo Crío decoración">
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
                    <p class="lb__description">Pechuga de pollo 100% natural sin tender y cuidadosamente deshuesada para conservar su calidad y frescura.</p>
                    <div class="lb__info d-flex">
                        <div class="lb__info-item left">
                            <div class="lb__features">
                                <div>
                                    <p class="lb__feature">
                                        <span class="lb__feature-icon"><span class="icon icon-peso-pieza"></span></span>
                                        Peso por pieza: <span class="lb__feature-unidad lb__peso-pieza">250 - 300g*</span>*
                                    </p>
                                    <p class="lb__feature">
                                        <span class="lb__feature-icon"><span class="icon icon-peso-caja"></span></span>
                                        Peso por caja: <span class="lb__feature-unidad lb__peso-caja">12 - 16 Kg*</span>*
                                    </p>
                                    <p class="lb__feature">
                                        <span class="lb__feature-icon"><span class="icon categoria icon-pollo-pieza"></span></span>
                                        Cada caja contiene: <span class="lb__feature-unidad lb__unidad">30 pzas.</span>
                                    </p>
                                    <p class="lb__feature-unidad lb__aprox">* Aproximadamente</p>
                                </div>
                            </div>
                            <div class="lb__footer">
                                <div class="lb__tips d-flex">
                                    <div class="lb__feature-icon"><span class="icon icon-temperatura"></span></div>
                                    <div class="lb__tips-content d-flex flex-column flex-justify-center">
                                        <p class="lb__tips-head">Consérvese de <span class="lb__temperatura">-10 a -18ºC</span></p>
                                        <p class="lb__tips-text">Transpórtese en unidades refrigeradas a una temperatura de <span class="lb__temperatura-transp"></span></p>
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
                <div class="lb__qty">
                    <div class="d-flex flex-align-center">
                        <p class="lb__qty-text">¿Cuántas cajas quieres pedir?</p>
                        <div class="catalogo-content__order-products__item-controls">
                            <span class="catalogo-content__order-products__item-control icon icon-minus-blue cursor-pointer"
                                  data-action="minus" data-id=""></span>
                            <input class="catalogo-content__order-products__item-controls-input" type="tel" name="qty" value="1">
                            <span class="catalogo-content__order-products__item-control icon icon-plus-blue cursor-pointer"
                                  data-action="plus" data-id=""></span>
                        </div>
                    </div>
                </div>
                <div class="lb__actions lb__container">
                    <div class="lb__actions-buttons">
                        <span class="button small orange lb-button-add">Agregar a carrito</span>
                        <span class="button small lb-button-update lb__close-btn">Actualizar</span>
                    </div>
                    <div class="lb__tips-icons d-flex">
                        <span class="lb__tips-icon icon icon-gluten"></span>
                        <span class="lb__tips-icon icon icon-hormonas"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== LIGHTBOX: TUTORIAL ========== --}}
    <div class="lb tutorial" id="tutorial">
        <div class="lb__overlay lb__close-btn"></div>
        <div class="lb__content">
            <div class="text-right lb__close lb__container">
                <span class="icon icon-close cursor-pointer lb__close-btn"></span>
            </div>
            <div class="lb__inner">
                <article class="lb__main lb__container">
                    <p class="lb__title">Bienvenido a la tienda Crio</p>
                    <p class="lb__description">¿Cómo hacer un pedido?</p>
                    <div class="swiper-container" id="tutorial-swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="tutorial__img-container">
                                    <img class="tutorial__img" src="/assets/img/tutorial/paso1.png" alt="">
                                </div>
                                <div class="tutorial__step">
                                    <p class="tutorial__step-title">1. Crea tu cuenta Crio</p>
                                    <p class="tutorial__step-text">Facilitará guardar tus datos y hacer pedidos</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tutorial__img-container">
                                    <img class="tutorial__img" src="/assets/img/tutorial/paso2.png" alt="">
                                </div>
                                <div class="tutorial__step">
                                    <p class="tutorial__step-title">2. Elige tus productos</p>
                                    <p class="tutorial__step-text">Selecciona un producto, ingresa la cantidad que necesitas y añádelo a tu carrito</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tutorial__img-container">
                                    <img class="tutorial__img" src="/assets/img/tutorial/paso3.png" alt="">
                                </div>
                                <div class="tutorial__step">
                                    <p class="tutorial__step-title">3. Dirección de entrega</p>
                                    <p class="tutorial__step-text">Ingresa la dirección a la que será entregado tu pedido</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tutorial__img-container">
                                    <img class="tutorial__img" src="/assets/img/tutorial/paso4.png" alt="">
                                </div>
                                <div class="tutorial__step">
                                    <p class="tutorial__step-title">¡Listo!</p>
                                    <p class="tutorial__step-text">Te contactaremos para confirmar y enviar tu pedido</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-button swiper-button-prev"></div>
                        <div class="swiper-button swiper-button-next"></div>
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="tutorial__buttons d-flex flex-justify-between">
                        <span class="button omitir lb__close-btn">Omitir</span>
                        <span class="button" id="tutorial-swiper-next">Finalizar</span>
                    </div>
                </article>
            </div>
        </div>
    </div>

    {{-- ========== LIGHTBOX: CONFIRMAR PEDIDO ========== --}}
    <div class="lb confirm" id="confirm">
        <div class="lb__overlay lb__close-btn"></div>
        <div class="lb__content">
            <div class="text-right lb__close lb__container">
                <span class="icon icon-close cursor-pointer lb__close-btn"></span>
            </div>
            <div class="lb__inner">
                <article class="lb__main lb__container">
                    <p class="lb__title">Confirmar pedido</p>
                    <div class="confirm__content">
                        <p class="confirm__title">Productos</p>
                        <div class="confirm__products"></div>
                    </div>
                    <p class="confirm__title">Dirección: &nbsp;&nbsp; <span class="confirm__address"></span></p>
                    <hr class="catalogo-content__order-divisor extra-big">
                    <div class="confirm__button text-center">
                        <span class="button white" id="confirm-button-close">VOLVER</span>
                        <span class="button orange" style="display: inline-block !important;" id="catalogo-cart-button-send">Hacer pedido</span>
                    </div>
                </article>
            </div>
        </div>
    </div>

</section>

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/estilos.catalogo.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/scripts.catalogo.js') }}"></script>
@endpush

@endsection


