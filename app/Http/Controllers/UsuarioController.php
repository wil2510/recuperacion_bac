<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        return response()->json(usuario::all());
    }

    public function store(Request $request)
    {
        $validated = $this->validateUsuario($request);
        $validated['name'] = $validated['name'] ?? $validated['nombre'];
        unset($validated['nombre']);

        $usuario = usuario::create($validated);

        return response()->json($usuario, 201);
    }

    public function show($id)
    {
        return response()->json(usuario::findOrFail($id));
    }

    public function update(Request $request, usuario $usuario)
    {
        $validated = $this->validateUsuario($request);
        $validated['name'] = $validated['name'] ?? $validated['nombre'];
        unset($validated['nombre']);
        $usuario->update($validated);

        return response()->json($usuario);
    }

    public function destroy(usuario $usuario)
    {
        $usuario->delete();
        return response()->json($usuario);
    }

    private function validateUsuario(Request $request): array
    {
        return $request->validate([
            'name' => 'required_without:nombre|string|max:255',
            'nombre' => 'required_without:name|string|max:255',
            'cedula' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'celular' => 'required|string|max:255',
        ]);
    }
}