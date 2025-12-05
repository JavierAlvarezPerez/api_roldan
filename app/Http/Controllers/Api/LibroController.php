<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Libros;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
                $libros = Libros::all();
        return response()->json(['data' => $libros], 200);
    }

    public function store (Request $request)
    {
        $libro = Libros::create($request->all());

        return response()->json(['data' => $libro], 201);

    }

    public function show($id)
    {
        $libro = Libros::find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado '], 404);
        }

        return response()->json(['data' => $libro], 200);
    }

    public function update(Request $request, $id)
    {
        $libro = Libros::find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $libro->update($request->all());

        return response()->json(['data' => $libro], 200);
    }

    public function destroy($id)
    {
        $libro = Libros::find($id);
        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }
        $libro->delete();
        return response()->json(['message' => 'Libro eliminado'], 200);
    }


}
