<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\User;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index()
    {
        $recursos = Recurso::with('user')->get();
        return view('recursos.index', compact('recursos'));
    }

    public function create()
    {
        $user = User::first();
        if (!$user) {
            return 'No hay usuarios en la base de datos. Crea uno primero.';
        }

        Recurso::create([
            'titulo' => 'Recurso de prueba',
            'descripcion' => 'Descripción del recurso de prueba.',
            'user_id' => $user->id,
        ]);

        return redirect()->route('recursos.index');
    }
}