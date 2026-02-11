<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Maestro;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegistroController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:alumno,aspirante,maestro,administrador',
            'NumeroTelefonico' => 'required|string|max:20',
            // Para maestro
            'maestrosName' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:activo,retirado'
        ]);

        DB::beginTransaction();

        try {
            $usuario = Usuario::create([
                'name' => $request->name,
                'lastName' => $request->lastName,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => $request->rol,
                'NumeroTelefonico' => $request->NumeroTelefonico,
            ]);

            if ($request->rol === 'maestro') {
                Maestro::create([
                    'maestrosName' => $request->maestrosName ?? $request->name,
                    'status' => $request->status ?? 'activo',
                    'FK_Usuario' => $usuario->id
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Usuario registrado correctamente'], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al registrar usuario', 'error' => $e->getMessage()], 500);
        }
    }
}


