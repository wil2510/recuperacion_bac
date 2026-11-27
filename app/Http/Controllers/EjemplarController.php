<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ejemplar;

class EjemplarController extends Controller
{
    public function index()
    {
        return response()->json(Ejemplar::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:255',
            'localizacion' => 'required|string|max:255',
            'libro_id' => 'nullable|integer|exists:libros,id',
        ]);

        $ejemplar = Ejemplar::create($validated);

        return response()->json($ejemplar, 201);
    }

    public function show($id)
    {
        return response()->json(Ejemplar::findOrFail($id));
    }

    public function update(Request $request, Ejemplar $ejemplar)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:255',
            'localizacion' => 'required|string|max:255',
            'libro_id' => 'nullable|integer|exists:libros,id',
        ]);

        $ejemplar->update($validated);

        return response()->json($ejemplar);
    }

    public function destroy(Ejemplar $ejemplar)
    {
        $ejemplar->delete();
        return response()->json($ejemplar);
    }
}