<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Típicos Catarina - @yield('titulo')</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        <script>
            (function () {
                try {
                    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('tema') || 'light');
                } catch (e) {}
            })();
        </script>

        /* boton del menu lateral */
        .btn-menu {
            border: none;
            background: transparent;
            padding: 5px 12px;
            cursor: pointer;
        }
        .icono-menu {
            width: 70px;
            height: 70px;
            object-fit: cover;     /* recorta sin deformar */
            border-radius: 50%;    /* círculo; quítalo si la quieres cuadrada */
            display: block;
        }
        .btn-menu:hover {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        /* menu lateral */
        .offcanvas { width: 320px !important; }

        .offcanvas-title { font-size: 1.5rem; }

        .offcanvas a { font-size: 1.15rem; padding: 1rem 1.25rem; }
        .offcanvas a i { font-size: 1.3rem; margin-right: 0.6rem; }

        /* las opciones del menu */
        .menu-link {
            display: block;
            padding: 14px 20px;
            color: #212529;
            text-decoration: none;
            font-size: 17px;
            border-bottom: 1px solid #eeeeee;
        }

        .menu-link:hover {
            background-color: #f1f1f1;
            color: #000;
        }

        .menu-icon {
            margin-right: 10px;
        }
        body { padding-bottom: 80px; }

        @media (min-width: 992px) {
            html { font-size: 112.5%; }   /* 18px: todo ~12% más grande */
        }
        @media (min-width: 1600px) {
            html { font-size: 125%; }     /* 20px: para monitores grandes */
        }

        .navbar-brand { font-size: 1.5rem; }
        .navbar-toggler, .navbar button { font-size: 1.6rem; }
        
        /* Letras de la gráfica */
        .apexcharts-title-text      { font-size: 22px !important; }
        .apexcharts-subtitle-text   { font-size: 16px !important; }
        .apexcharts-legend-text     { font-size: 18px !important; }
        .apexcharts-datalabel,
        .apexcharts-datalabel-label,
        .apexcharts-datalabel-value { font-size: 18px !important; }
        .apexcharts-tooltip         { font-size: 16px !important; }

        /* Separación entre los elementos de la leyenda */
        .apexcharts-legend-series   { margin: 8px 0 !important; }
        .apexcharts-legend-marker   { width: 16px !important; height: 16px !important; }

        [data-bs-theme="dark"] .apexcharts-title-text,
        [data-bs-theme="dark"] .apexcharts-subtitle-text,
        [data-bs-theme="dark"] .apexcharts-text { fill: #e9ecef !important; }

        [data-bs-theme="dark"] .apexcharts-legend-text { color: #e9ecef !important; }

        [data-bs-theme="dark"] .offcanvas {
            background-color: #212529;
            color: #f8f9fa;
        }

        [data-bs-theme="dark"] .offcanvas .list-group-item,
        [data-bs-theme="dark"] .offcanvas a {
            background-color: transparent;
            color: #f8f9fa !important;
            border-color: rgba(255, 255, 255, 0.15);
        }

        [data-bs-theme="dark"] .offcanvas .list-group-item:hover,
        [data-bs-theme="dark"] .offcanvas a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .icono-menu {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 50%;
            flex-shrink: 0;
        }
    </style>
</head>

<body class="bg-body-tertiary">

    <!-- barra superior -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid px-3 px-lg-4">

            <!-- Botón del menú lateral -->
            <button class="btn-menu me-2"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#menuLateral"
                    aria-controls="menuLateral"
                    aria-label="Abrir menú">

                <i class="bi bi-three-dots-vertical"></i>
            </button>

            <!-- titulo o nombre del sistema -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('inicio') }}">
                <img src="{{ asset('images/tipicos.jpg') }}" class="icono-menu me-2" alt="Típicos Catarina">
                Típicos Catarina
            </a>
                        <button type="button" id="btn-tema" class="btn btn-outline-light btn-sm ms-auto" title="Cambiar tema">
                <i id="icono-tema" class="bi bi-moon-stars-fill"></i>
            </button>

        </div>
    </nav>


    <!-- menu lateral -->
    <div 
        class="offcanvas offcanvas-start"
        tabindex="-1"
        id="menuLateral"
        aria-labelledby="menuLateralLabel">

        <!-- Encabezado -->
        <div class="offcanvas-header">

            <h5 class="offcanvas-title" id="menuLateralLabel">
                Típicos Catarina
            </h5>

            <button 
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                aria-label="Cerrar">
            </button>

        </div>


        <!-- opciones del menu -->
        <div class="offcanvas-body p-0">

            <a href="{{ route('inicio') }}" class="menu-link">
                <i class="bi bi-house-heart-fill"></i>
                Inicio 
            </a>

            <a href="{{ route('ventas.create') }}" class="menu-link">
                <i class="bi bi-cart-plus"></i>
                    Nueva Venta
            </a>

            <a href="{{ route('ventas.index') }}" class="menu-link">
                    <i class="bi bi-search-heart"></i>
                    Buscar Venta
            </a>

            <a href="{{ route('envios.index') }}" class="menu-link">
                    <i class="bi bi-truck"></i>
                    Envíos
            </a>

            <a href="{{ route('productos.index') }}" class="menu-link">
                <i class="bi bi-box-seam-fill"></i>
                Productos
            </a>

        </div>

    </div>


    <!-- contenido  -->
    <div class="container-fluid px-3 px-lg-4 py-4">
        @yield('contenido')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const btnTema   = document.getElementById('btn-tema');
        const iconoTema = document.getElementById('icono-tema');

        function pintarIcono(tema) {
            iconoTema.className = tema === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }

        // Al cargar: toma el tema guardado, sin volver a guardarlo
        let temaInicial = 'light';
        try { temaInicial = localStorage.getItem('tema') || 'light'; } catch (e) {}
        document.documentElement.setAttribute('data-bs-theme', temaInicial);
        pintarIcono(temaInicial);

        // Al presionar: cambia y guarda
        btnTema.addEventListener('click', () => {
            const nuevo = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', nuevo);
            pintarIcono(nuevo);
            try { localStorage.setItem('tema', nuevo); } catch (e) {}
        });
    </script>
</body>
</html>