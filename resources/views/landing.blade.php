@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="container-grid">
        
        {{-- Columna izquierda --}}
        <div class="col promo">
            <h2>🏋️‍♂️ Entrenamiento Personalizado</h2>
            <img src="{{ asset('images/entrenamiento.jpg') }}" alt="Entrenamiento">
            <p>Recibe un plan hecho a tu medida por nuestros coaches expertos.</p>
        </div>

        {{-- Columna central --}}
        <div class="col center">
            <h1 class="title">GYM POWER HOUSE</h1>
            <p class="subtitle">Transforma tu cuerpo, mejora tu mente y alcanza tus metas con nosotros.</p>

            <div class="gym-image">
                <img src="{{ asset('images/gimnasio.jpg') }}" alt="Gimnasio moderno">
            </div>

            <div class="services">
                <div class="service">🔥 Rutinas de fuerza</div>
                <div class="service">🔥 Cardio intensivo</div>
                <div class="service">🔥 Asesoramiento nutricional</div>
                <div class="service">🔥 Clases de yoga</div>
                <div class="service">🔥 Planes personalizados</div>
            </div>

            <a href="#join" class="btn">¡Únete hoy!</a>
        </div>

        {{-- Columna derecha --}}
        <div class="col promo">
            <h2>🔥 Oferta Especial 🔥</h2>
            <img src="{{ asset('images/membresia.jpg') }}" alt="Membresía gimnasio">
            <p>Obtén 1 mes gratis al registrarte este mes.</p>
        </div>
    </div>
</section>

{{-- Sección de contacto / suscripción --}}
<section id="join" class="order">
    <div class="container-order">
        <h2>Contáctanos</h2>
        <p>📞 Teléfono: <strong>+591 65727955</strong></p>
        <p>📍 Dirección: Calle Fitness #123, Zona Centro</p>
        <a class="btn" href="tel:+5917XXXXXXX">Llamar ahora</a>
    </div>
</section>
@endsection
