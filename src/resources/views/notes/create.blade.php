@extends('layouts.app')

@section('title', 'Crear Nota')

@section('content')
    <h2>Crear Nueva Nota</h2>

    <form action="{{ route('note.store') }}" method="POST">
        @csrf
        <div>
            <label>Título:</label>
            <input type="text" name="title" required>
        </div>
        <div>
            <label>Descripción:</label>
            <textarea name="description" required></textarea>
        </div>
        <div>
            <label>Fecha:</label>
            <input type="date" name="date" required>
        </div>
        <div>
            <label>
                <input type="checkbox" name="done" value="1"> Hecha
            </label>
        </div>
        <button type="submit">Guardar</button>
    </form>
@endsection