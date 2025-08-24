<?php

namespace App\Http\Controllers;

use App\Models\Homepage;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    // Listar todos los registros
    public function index()
    {
        return response()->json(Homepage::all());
    }

    // Mostrar un registro específico
    public function show($id)
    {
        $homepage = Homepage::findOrFail($id);
        return response()->json($homepage);
    }

    // Crear un registro
    public function store(Request $request)
    {
        $data = $request->all();

        // Manejo de imágenes
        foreach ($request->allFiles() as $key => $file) {
            $fileName = time().'_'.$key.'.'.$file->extension();
            $file->move(public_path('images'), $fileName);
            $data[$key] = 'images/'.$fileName;
        }

        $homepage = Homepage::create($data);

        return response()->json($homepage, 201);
    }

    // Actualizar un registro
    public function update(Request $request, $id)
    {
        $homepage = Homepage::findOrFail($id);
        $data = $request->all();

        // Manejo de imágenes
        foreach ($request->allFiles() as $key => $file) {
            $fileName = time().'_'.$key.'.'.$file->extension();
            $file->move(public_path('images'), $fileName);
            $data[$key] = 'images/'.$fileName;
        }

        $homepage->update($data);

        return response()->json($homepage);
    }

    // Eliminar un registro
    public function destroy($id)
    {
        $homepage = Homepage::findOrFail($id);
        $homepage->delete();

        return response()->json(['message' => 'Registro eliminado correctamente']);
    }
}
