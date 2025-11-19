<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vicencci</title>

    <!-- General CSS Files -->
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleAll.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>
    <style>
        .modal-backdrop {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 0;
            background-color: rgba(255, 255, 255, 9);
        }
    </style>
</head>

<body>
<div id="app">
    <div class="main-wrapper">
        <div class="navbar-bg"></div>
        <nav class="navbar navbar-expand-lg main-navbar">
            <form class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                    <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
                </ul>
                <div class="search-element">
                </div>
            </form>
            {{--logeo--}}
            <ul class="navbar-nav navbar-right">

                <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                        <img alt="image" src="{{ asset('Plantilla\img\avatar\avatar-1.png') }}" class="rounded-circle mr-1">
                        <div class="d-sm-none d-lg-inline-block">{{ Auth::user()->name }} <span class="caret"></span></div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item has-icon text-danger" href="{{ route('Welcome') }}"
                           onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>

            </ul>
        </nav>
        <div class="main-sidebar">
            <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="index.html">Vicencci</a>
                </div>
                @can('menuRRHH')
                    <ul class="sidebar-menu">

                        <li class="menu-header">Personal</li>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-list"></i> <span>Personal</span></a>
                            @can('SubMenuRRHH')
                                <ul class="dropdown-menu">
                                    <li><a class="nav-link" href="{{ url("/Personal") }}">Listar Personal</a></li>
                                </ul>
                            @endcan
                        </li>

                    </ul>
                @endcan
                @can('menuINV')
                    <ul class="sidebar-menu">
                        <li class="menu-header">Inventario</li>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-columns"></i> <span>Inventario</span></a>
                            <ul class="dropdown-menu">
                                @if (auth()->user()->perfil==1)
                                    <li><a class="nav-link" href="{{ route("ViewCreateAlmacen") }}">Crear Almacen</a></li>
                                    <li><a class="nav-link" href="{{ route("IndexTipoElemento") }}">Crear Tipo de Artículo</a></li>
                                    <li><a class="nav-link" href="{{ route("NewElementView") }}">Agregar Inventario</a></li>
                                    <li><a class="nav-link" href="{{ route("ViewReporteGeneral") }}">Reporte General</a></li>
                                    <li><a class="nav-link" href="{{ route("ViewReporteFechas") }}">Reporte por fechas</a><br></li>
                                    <li><a class="nav-link" href="{{ route("ViewSearchInventario") }}">Consulta por Nº de inventario</a></li>
                                @else
                                    <li><a class="nav-link" href="{{ route("NewElementView") }}">Agregar Inventario</a></li>
                                @endif

                            </ul>
                        </li>
                    </ul>
                @endcan

            </aside>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <section class="section">
                @yield('content')
            </section>
        </div>

    </div>
</div>

<!-- General JS Scripts -->

<script src="{{ asset('js/jsAll.js') }}"></script>


</body>
</html>
