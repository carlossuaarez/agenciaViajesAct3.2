@extends('layouts.app')

@section('title', 'Listado de Notas')

@section('content')
    <h2>Listado de Notas</h2>

    @forelse ($notes as $note)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3>
                <a href="{{ route('note.show', $note) }}">{{ $note->title }}</a>
            </h3>
            <p>{{ $note->description }}</p>
            <p><strong>Fecha:</strong> {{ $note->date }}</p>
            <p><strong>Hecha:</strong> {{ $note->done ? 'Sí' : 'No' }}</p>

            <a href="{{ route('note.edit', $note) }}">Editar</a>

            <form action="{{ route('note.destroy', $note) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </div>
    @empty
        <p>No hay notas disponibles.</p>
    @endforelse
@endsection