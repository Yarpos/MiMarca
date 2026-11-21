@extends('layouts.app')

@section('title', 'Mi Marca | Eventos que dejan huella')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hero-copy">
                <span class="eyebrow">Experiencias extraordinarias</span>
                <h1 class="mt-3 mb-4">Tu idea merece <span style="color:var(--mm-primary)">brillar.</span></h1>
                <p>Transformamos tus celebraciones, eventos y activaciones en experiencias memorables. Diseñamos cada detalle para que tu marca y tus momentos sean inolvidables.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-mm" href="#servicios">Descubrir servicios</a>
                    <a class="btn btn-outline-mm" href="#contacto">Hablemos de tu evento</a>
                </div>
            </div>
            <div class="col-lg-6"><div class="hero-art" role="img" aria-label="Decoración elegante de evento"></div></div>
        </div>
    </div>
</section>

<section class="section" id="servicios">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Lo que hacemos</span>
            <h2 class="section-title mt-2">Soluciones para cada ocasión</h2>
            <p class="section-subtitle mx-auto">Unimos creatividad, planificación y ejecución para convertir tus objetivos en experiencias que conectan con las personas.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <article class="service-card">
                    <div class="service-icon">✦</div>
                    <h3>Ambientación</h3>
                    <p>Diseñamos espacios con personalidad, cuidando cada elemento para crear una atmósfera única.</p>
                    <a href="#contacto" class="text-decoration-none fw-bold" style="color:var(--mm-primary)">Solicitar información →</a>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-card">
                    <div class="service-icon">◈</div>
                    <h3>Activaciones BTL</h3>
                    <p>Experiencias de marca que acercan tu negocio a las personas y generan conexiones reales.</p>
                    <a href="#contacto" class="text-decoration-none fw-bold" style="color:var(--mm-primary)">Solicitar información →</a>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-card">
                    <div class="service-icon">▣</div>
                    <h3>Material POP</h3>
                    <p>Displays y materiales promocionales diseñados para destacar tu marca en el punto de venta.</p>
                    <a href="#contacto" class="text-decoration-none fw-bold" style="color:var(--mm-primary)">Solicitar información →</a>
                </article>
            </div>
            <div class="col-md-6 col-lg-3">
                <article class="service-card">
                    <div class="service-icon">✧</div>
                    <h3>Merchandising</h3>
                    <p>Productos personalizados que comunican, representan y fortalecen la identidad de tu marca.</p>
                    <a href="#contacto" class="text-decoration-none fw-bold" style="color:var(--mm-primary)">Solicitar información →</a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0" id="nosotros">
    <div class="container">
        <div class="about-panel">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="eyebrow">Nuestra esencia</span>
                    <h2 class="section-title text-white mt-2">Ideas que se convierten en momentos.</h2>
                    <p class="mt-3 mb-0">En Mi Marca creemos que cada evento tiene una historia. Nuestro trabajo es ayudarte a contarla con creatividad, planificación y atención a los detalles. Nos involucramos desde la idea inicial hasta la ejecución para que puedas disfrutar de una experiencia organizada y especial.</p>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6"><div class="number">01</div><div class="fw-bold">Creatividad</div><small class="text-light opacity-75">Ideas pensadas para vos</small></div>
                        <div class="col-6"><div class="number">02</div><div class="fw-bold">Planificación</div><small class="text-light opacity-75">Cada detalle importa</small></div>
                        <div class="col-6"><div class="number">03</div><div class="fw-bold">Calidad</div><small class="text-light opacity-75">Resultados que destacan</small></div>
                        <div class="col-6"><div class="number">04</div><div class="fw-bold">Compromiso</div><small class="text-light opacity-75">De principio a fin</small></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0" id="contacto">
    <div class="container">
        <div class="cta">
            <span class="eyebrow">Comencemos</span>
            <h2 class="section-title mt-2">¿Tenés una idea en mente?</h2>
            <p class="section-subtitle mx-auto mb-4">Contanos qué estás imaginando y trabajemos juntos para hacerlo realidad.</p>
            <a class="btn btn-mm" href="mailto:info@mimarca.com?subject=Solicitud%20de%20cotizaci%C3%B3n%20Mi%20Marca">Solicitar cotización</a>
        </div>
    </div>
</section>
@endsection
