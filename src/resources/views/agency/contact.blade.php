@extends('layouts.agency')

@section('title', 'Contacto')

@section('content')
    <h1>Contacto</h1>
    
    <div class="contact-info">
        <p><strong>Teléfono:</strong> <a href="tel:+34123456789">132 456 789</a></p>
        <p><strong>Email:</strong> <a href="mailto:info@viajeshorizonte.com">carlos@grao.com</a></p>
        <p><strong>Dirección:</strong> Calle Escalante 123, 46021 Valencia</p>
    </div>

    <div class="map">
        <img src="{{ asset('assets/images/mapa.jpeg') }}" alt="Mapa de ubicación de la agencia">
    </div>
@endsection