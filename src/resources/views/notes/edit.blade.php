@extends('layouts.app')

@section('title', 'Editar Nota')

@section('content')
    <h2>Editar Nota</h2>

    <form action="{{ route('note.update', $note) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Título:</label>
            <input type="text" name="title" value="{{ $note->title }}" required>
        </div>
        <div>
            <label>Descripción:</label>
            <textarea name="description" required>{{ $note->description }}</textarea>
        </div>
        <div>
            <label>Fecha:</label>
            <input type="date" name="date" value="{{ $note->date }}" required>
        </div>
        <div>
            <label>
                <input type="checkbox" name="done" value="1" {{ $note->done ? 'checked' : '' }}> Hecha
            </label>
        </div>
        <button type="submit">Actualizar</button>
    </form>
@endsection