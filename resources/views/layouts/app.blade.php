<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- Prueba de mailertrap -->
    <meta name="description" content="{{ $description ?? '' }}">
    <title>{{ $title ?? 'Grupo Crío' }} | Grupo Crío</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-icon-192x192.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- CSS del proyecto -->
    <link rel="stylesheet" href="{{ asset('css/estilos.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.modal.css') }}">
    
    @stack('styles')
</head>

<body id="body">

@if(request()->is('/'))
    <div class="background-color" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content borderRadious">
                <div class="modal-header">
                    <h4 class="modal-title">Aviso</h4>
                    <button type="button" class="close">&times;</button>
                </div>
                <div class="modal-body">
                    <img id="Image0" src="{{ asset('assets/img/Avisos/avisoPishing271120.png') }}" alt="AvisoPishing" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="btnClose">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="overlay btn-close-order" id="body-overlay"></div>

    <div id="loading">
        <div id="loading-container">
            <img src="{{ asset('assets/img/logoCrio_web.png') }}" alt="Grupo Crío">
            <p>Cargando</p>
        </div>
    </div>
@endif

    {{-- HEADER / MENU --}}
<header class="site-header {{ $menu_position ?? 'top' }}">
    <div class="site-header__linea-crio" id="linea-crio">
        <a href="tel:9999421340">
            <img src="/assets/img/home/start/linea-crio.png" alt="Grupo Crío">    
            <!-- <img src="/assets/img/menu/linea-crio.png" alt="Grupo Crío"> -->
        </a>
    </div>
    <div class="site-header__bar navbarBackgroundColor" id="crioNavbar">
        <div class="site-header__logo" >
            <a href="/">
                <img id="header-logo-image" src="/assets/img/menu/logo.png" alt="Grupo Crío" class="site-header__logo-image hideElement">
            </a>
        </div>
        <nav class="site-header__nav" role="navigation">
            <ul class="site-header__linklist">
                <li class="site-header__linklist-item">
                    <a href="/" class="site-header__link inicio">
                        <img src="/assets/img/menu/icon-inicio.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Inicio</b></p>
                    </a>
                </li>
                <li class="site-header__linklist-item">
                    <a href="/productos/huevo" class="site-header__link huevo">
                        <img src="/assets/img/menu/icon-huevo.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Huevo</b> fresco</p>
                    </a>
                </li>
                <li class="site-header__linklist-item">
                    <a href="/productos/pollo" class="site-header__link pollo">
                        <img src="/assets/img/menu/icon-pollo.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Pollo</b> fresco</p>
                    </a>
                </li>
                <li class="site-header__linklist-item">
                    <a href="/recipes/kanban" class="site-header__link pollo">
                        <img src="/assets/img/menu/icon_recipe.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Recetas</b></p>
                    </a>
                </li>
                <li class="site-header__linklist-item">
                    <a href="/#contacto" class="site-header__link contacto">
                        <img src="/assets/img/menu/icon-contacto.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Contacto</b></p>
                    </a>
                </li>
                <li class="site-header__linklist-item acceso">
                    <a href="https://www.crio.com.mx:8085/Seguridad2021/Cuenta/LoginUI.aspx" target="_blank" class="site-header__link acceso acceso-interno">
                        <img src="/assets/img/menu/icon-acceso-interno.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Acceso</b> interno</p>
                    </a>
                </li>
                <li class="site-header__linklist-item acceso">
                    <a href="http://www.crio.com.mx:8080/Facturacion2014/Procesos/Externo/DescargaCP/RegistroRFC.aspx" target="_blank" class="site-header__link acceso acceso-clientes">
                        <img src="/assets/img/menu/icon-acceso-clientes.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Acceso</b> clientes</p>
                    </a>
                </li>
                <li class="site-header__linklist-item more">
                    <a class="site-header__link dropdown-button">
                        <img src="/assets/img/menu/icon-more.png" alt="Grupo Crío" class="site-header__link-image">
                        <p class="site-header__link-text"><b>Más</b></p>
                    </a>
                    <div class="dropdown">
                        <ul class="site-header__sublinklist">
                            <li class="site-header__sublinklist-item">
                                <a href="https://www.crio.com.mx:8085/Seguridad2021/Cuenta/LoginUI.aspx" target="_blank" class="site-header__sublinklist-link interno">
                                    <img class="site-header__link-image" src="/assets/img/menu/icon-acceso-interno.png" alt="Grupo Crío">
                                    <p class="site-header__link-text"><b>Acceso</b> interno</p>
                                </a>
                            </li>
                            <li class="site-header__sublinklist-item">
                                <a href="http://www.crio.com.mx:8080/Facturacion2014/Procesos/Externo/DescargaCP/RegistroRFC.aspx" target="_blank" class="site-header__sublinklist-link">
                                    <img class="site-header__link-image" src="/assets/img/menu/icon-acceso-clientes.png" alt="Grupo Crío">
                                    <p class="site-header__link-text"><b>Acceso</b> clientes</p>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
    <div class="site-header__bottombar" id="crioBottombar">
        <ul class="site-header__bottombar-list">
            <li class="site-header__bottombar-item">
                <a href="/historia">
                    <div class="d-flex flex-align-center">
                        <span class="icon icon-menu-historia"></span>
                        <p class="site-header__bottombar-text">Nuestra <span>historia</span></p>
                    </div>
                </a>
            </li>
            <li class="site-header__bottombar-item qs">
                <a href="/quienes-somos">
                    <div class="d-flex flex-align-center">
                        <span class="icon icon-menu-about"></span>
                        <p class="site-header__bottombar-text">Quiénes <span>somos</span></p>
                    </div>
                </a>
            </li>
            <!-- <li class="site-header__bottombar-item">
                <a href="#">
                    <div class="d-flex flex-align-center">
                        <span class="icon icon-menu-cuidado"></span>
                        <p class="site-header__bottombar-text">Cuidado <span>animal</span></p>
                    </div>
                </a>
            </li> -->
            <!-- <li class="site-header__bottombar-item">
                <a href="#">
                    <div class="d-flex flex-align-center">
                        <span class="icon icon-menu-rh"></span>
                        <p class="site-header__bottombar-text">Recursos <span>humanos</span></p>
                    </div>
                </a>
            </li> -->
        </ul>
    </div>
</header>

    {{-- CONTENIDO DE CADA PÁGINA --}}
    <main>
        @yield('content')
    </main>




    {{-- FOOTER --}}
    <footer class="site-footer">
        <div class="site-footer-content d-flex flex-justify-between">
            <div class="site-footer-content__left d-flex">
                <!-- <div class="site-footer-logo"><img class="site-footer-logo__image" src="/assets/img/footer/logo.png" alt="Grupo Crío"></div> -->
                <div class="site-footer-content__text">
                    <p class="site-footer-title">Productora Nacional de Huevo S.A. de C.V.</p>
                    <p class="site-footer-address">Calle 18 Nº 205 A entre 29 y 31, Col. García Ginerés. C.P. 97070 <br>Mérida, Yucatán, México. Tel: (999) 942 1340</p>
                    <p class="site-footer-legal copyright">2019 &copy;&nbsp;Grupo Crío.</p>
                    <div class="site-footer-legal__links">
                        <a href="/terminos-de-uso" class="site-footer-legal link">Términos de uso</a>
                        <a href="/aviso-de-privacidad" class="site-footer-legal link">Aviso de privacidad</a>
                    </div>
                </div>
            </div>
            <div class="site-footer-content__right logo-size-lineacrio">
                <div class="site-footer-linea-crio">
                    <a href="tel:529999421340">
                        <img src="/assets/img/footer/linea-crio.png" alt="Grupo Crío">
                    </a>
                </div>
                <!-- <a href="/" class="site-footer-domain">www.crio.com.mx</a> -->
            </div>
        </div>
    </footer>

<!-- 1. Variables globales -->
<script>
    window.isMobile = @json(isset($is_mobile) && $is_mobile);
    window.windowWidth = window.innerWidth;
    window.windowHeight = window.innerHeight;
</script>

<!-- 2. scripts.base.js PRIMERO (contiene jQuery adentro) -->
@if(!($is_mobile ?? false))
    <script src="{{ asset('js/scripts.base.js') }}"></script>
@else
    <script src="{{ asset('js/scripts.base_mobile.js') }}"></script>
@endif

<!-- 3. Bootstrap DESPUÉS de jQuery -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- 4. Scripts de cada página al final -->
<script>
    // Ocultar loading cuando la página termina de cargar
    $(window).on('load', function() {
        $('#loading').fadeOut(300);
    });
    
    // Seguro de emergencia: si tarda más de 5s, ocultar de todos modos
    setTimeout(function() {
        $('#loading').fadeOut(300);
    }, 5000);
</script>


@stack('scripts')
</body>
</html>