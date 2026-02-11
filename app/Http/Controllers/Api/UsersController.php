<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'   => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'telefono' => 'required|string|max:15',
        ]);

        $user = User::create([
            'name'             => $validated['nombre'],
            'email'            => $validated['email'],
            'numeroTelefonico' => $validated['telefono'],
            'password'         => bcrypt('123456'), // temporal
            'rol'              => 'alumno',
            'lastName'         => 'NA',
            'fechaNacimiento'  => '2000-01-01',
            'codigoPostal'     => '00000'
        ]);

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'data' => $user
        ], 201);
    }
}