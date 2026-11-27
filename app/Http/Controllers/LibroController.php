<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\libro;
use Cloudinary\Cloudinary;

class LibroController extends Controller
{
    public function index(){

        $libros = Libro::all();
        return response()->json($libros);

    }

    public function store(Request $request){

        $request->validate([
            'codigo' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $resultado = $cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => 'libros',
                'resource_type' => 'image',
            ]
        );

        $libros = Libro::create([
            'codigo' => $request->codigo,
            'editorial' => $request->editorial,
            'autor' => $request->autor,
            'titulo' => $request->titulo,
            'imagen_url' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id'],
        ]);

        return response()->json([
            'message' => 'Libro creado correctamente',
            'data' => $libros,
        ], 201);
    }

    public function show ($id){
        $libros = Libro::findOrFail($id);
        return response()->json($libros);
    }

    public function update(Request $request, Libro $libro){
        $libro->update($request->all());
        return response()->json($libro);
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();
        return response()->json($libro);
    }
}