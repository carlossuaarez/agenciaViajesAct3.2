<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        return view('users.index', compact('usuarios'));
    }

    public function create()
    {
        // Usuario 1: asignación directa
        $user1 = new User();
        $user1->name = 'Juan Pérez';
        $user1->email = 'juan@example.com';
        $user1->password = Hash::make('password123');
        $user1->age = 30;
        $user1->address = 'Calle Mayor 1';
        $user1->zipCode = '28080';
        $user1->save();

        // Usuario 2: asignación masiva con updateOrCreate para evitar duplicados
        User::updateOrCreate(
            ['email' => 'maria@example.com'], // Busca por email
            [
                'name' => 'María García',
                'password' => Hash::make('password456'),
                'age' => 25,
                'address' => 'Avenida Siempre Viva 742',
                'zipCode' => '28081',
            ]
        );

        return redirect()->route('user.index');
    }
    
    public function withResources()
    {
        $usuarios = User::with('recursos')->get();
        return view('users.withResources', compact('usuarios'));
    }
}
