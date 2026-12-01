<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Mi Marca | Eventos que dejan huella')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --mm-dark: #17212b;
            --mm-primary: #d97757;
            --mm-cream: #f7f4ef;
            --mm-muted: #6b7280
        }

        * {
            box-sizing: border-box
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--mm-dark);
            background: #fff
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: -.04em;
            font-size: 1.65rem
        }

        .navbar {
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid #eee
        }

        .nav-link {
            color: #374151 !important;
            font-weight: 600;
            font-size: .94rem
        }

        .nav-link:hover {
            color: var(--mm-primary) !important
        }

        .btn-mm {
            background: var(--mm-primary);
            color: white;
            border: 1px solid var(--mm-primary);
            border-radius: 999px;
            padding: .78rem 1.45rem;
            font-weight: 700
        }

        .btn-mm:hover {
            background: #c56545;
            color: white;
            border-color: #c56545
        }

        .btn-outline-mm {
            border: 1px solid var(--mm-dark);
            color: var(--mm-dark);
            border-radius: 999px;
            padding: .78rem 1.45rem;
            font-weight: 700
        }

        .btn-outline-mm:hover {
            background: var(--mm-dark);
            color: white
        }

        .hero {
            background: var(--mm-cream);
            min-height: 590px;
            display: flex;
            align-items: center;
            overflow: hidden
        }

        .hero-copy {
            padding: 5rem 0
        }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: .18em;
            font-size: .78rem;
            font-weight: 700;
            color: var(--mm-primary)
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 6vw, 5.2rem);
            line-height: 1.04;
            letter-spacing: -.04em
        }

        .hero p {
            max-width: 530px;
            color: #59636e;
            font-size: 1.12rem;
            line-height: 1.8
        }

        .hero-art {
            min-height: 450px;
            border-radius: 2rem;
            background: linear-gradient(135deg, rgba(23, 33, 43, .05), rgba(217, 119, 87, .25)), url('https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1400&q=85') center/cover;
            position: relative
        }

        .hero-art:after {
            content: '';
            position: absolute;
            inset: 1.2rem;
            border: 1px solid rgba(255, 255, 255, .6);
            border-radius: 1.5rem
        }

        .section {
            padding: 5.5rem 0
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            letter-spacing: -.03em
        }

        .section-subtitle {
            color: var(--mm-muted);
            max-width: 650px;
            line-height: 1.8
        }

        .service-card {
            border: 1px solid #ece8e3;
            border-radius: 1.4rem;
            padding: 2rem;
            height: 100%;
            transition: transform .2s, box-shadow .2s;
            background: white
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(23, 33, 43, .08)
        }

        .service-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem
        }

        .service-card p {
            color: var(--mm-muted);
            line-height: 1.75
        }

        .about-panel {
            background: var(--mm-dark);
            color: white;
            border-radius: 2rem;
            padding: 3.5rem
        }

        .about-panel p {
            color: #cbd5df;
            line-height: 1.8
        }

        .number {
            color: var(--mm-primary);
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700
        }

        .cta {
            background: #f8e7df;
            border-radius: 2rem;
            padding: 4rem 2rem;
            text-align: center
        }

        footer {
            background: var(--mm-dark);
            color: white;
            padding: 3rem 0
        }

        footer a {
            color: #d9e0e6;
            text-decoration: none
        }

        footer a:hover {
            color: white
        }

        .form-control {
            padding: .75rem;
            border-radius: .7rem;
            border-color: #dee2e6
        }

        .form-control:focus {
            border-color: var(--mm-primary);
            box-shadow: 0 0 0 .2rem rgba(217, 119, 87, .15)
        }

        @media(max-width:991px) {
            .hero-art {
                min-height: 350px;
                margin-bottom: 2rem
            }

            .hero-copy {
                padding: 3rem 0
            }
        }

        @media(max-width:575px) {
            .hero {
                min-height: auto
            }

            .section {
                padding: 3.5rem 0
            }

            .about-panel {
                padding: 2rem
            }
        }
    </style>@stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand brand-name" href="{{ route('home') }}">Mi Marca<span style="color:var(--mm-primary)">.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalogo.index') }}">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#servicios">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#nosotros">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contacto">Contacto</a></li>
                    @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Ingresar
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-mm" href="{{ route('register') }}">
                            Crear cuenta
                        </a>
                    </li>
                    @else

                    @if(auth()->user()->hasRole('empleado'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('empleado.dashboard') }}">
                            Panel administrativo
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('empleado.reservaciones.index') }}">
                            Reservaciones
                        </a>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('empleado.ingresos.index') }}">Ingresos y ventas</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('empleado.clientes.index') }}">Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('empleado.productos.index') }}">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('empleado.reportes.index') }}">Reportes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('empleado.auditoria.index') }}">Auditoría</a></li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reservaciones.index') }}">
                            Mis reservaciones
                        </a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Mi cuenta
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-mm" type="submit">
                                Salir
                            </button>
                        </form>
                    </li>

                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    @if(session('success'))<div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    </div>@endif
    <main>@yield('content')</main>
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="brand-name mb-2">Mi Marca<span style="color:var(--mm-primary)">.</span></div>
                    <p class="text-light opacity-75 mb-0">Creamos experiencias, celebramos momentos y damos vida a tus ideas.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold">Explora</h6>
                    <div class="d-flex flex-column gap-2"><a href="{{ route('catalogo.index') }}">Catálogo</a><a href="{{ route('home') }}#servicios">Servicios</a><a href="{{ route('home') }}#nosotros">Nosotros</a><a href="{{ route('home') }}#contacto">Contacto</a></div>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold">Contacto</h6>
                    <p class="mb-1 text-light opacity-75">Honduras</p><a href="{{ route('home') }}#contacto">Solicita una cotización</a>
                </div>
            </div>
            <hr class="border-secondary my-4"><small class="text-light opacity-50">© {{ date('Y') }} Mi Marca. Todos los derechos reservados.</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>@stack('scripts')
</body>

</html>