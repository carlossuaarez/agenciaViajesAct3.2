@extends('layouts.agency')

@section('title', 'Servicios')

@section('content')
    <h1>Nuestros Destinos</h1>

    <div class="services-grid">
        <x-card 
            title="París" 
            price="450€" 
            duration="5" 
            description="Descubre la ciudad del amor con sus monumentos más icónicos." 
            link="https://es.wikipedia.org/wiki/Par%C3%ADs"
        >
            <img src="{{ asset('assets/images/paris.jpeg') }}" alt="Vista de la Torre Eiffel en París">
        </x-card>

        <x-card 
            title="Roma" 
            price="380€" 
            duration="4" 
            description="Sumérgete en la historia del Imperio Romano y su gastronomía." 
            link="https://es.wikipedia.org/wiki/Roma"
        >
            <img src="{{ asset('assets/images/roma.jpeg') }}" alt="Vista del Coliseo Romano">
        </x-card>

        <x-card 
            title="Londres" 
            price="520€" 
            duration="6" 
            description="Explora la capital británica, sus museos y su ambiente único." 
            link="https://es.wikipedia.org/wiki/Londres"
        >
            <img src="{{ asset('assets/images/londres.jpeg') }}" alt="Vista del Big Ben en Londres">
        </x-card>
    </div>
@endsection