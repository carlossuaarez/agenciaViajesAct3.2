@extends('landing.layouts.landing')
@section('title', 'Servicios')
@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Servicio 1" content="Descripción breve del servicio 1.">
        <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio 1">
    </x-card>

    <x-card title="Servicio 2" content="Descripción breve del servicio 2.">
        <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio 2">
    </x-card>

    <x-card title="Servicio 3" content="Descripción breve del servicio 3.">
        <img src="{{ asset('assets/images/servicios.png') }}" alt="Servicio 3">
    </x-card>
@endsection