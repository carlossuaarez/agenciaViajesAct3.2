@extends('layouts.app')

@section('title', 'Detalle de Nota')

@section('content')
    <h2>{{ $note->title }}</h2>
    <p>{{ $note->description }}</p>
    <p><strong>Fecha:</strong> {{ $note->date }}</p>
    <p><strong>Hecha:</strong> {{ $note->done ? 'Sí' : 'No' }}</p>

    <a href="{{ route('note.index') }}">Volver al listado</a>
@endsection