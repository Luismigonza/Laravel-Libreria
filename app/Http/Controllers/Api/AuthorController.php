<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use http\Env\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();

        if ($authors->isEmpty()) {
            $data = [
              'message' => 'No se encontraron autores',
              'status' => 404
            ];
            return response()->json($data, $data['status']);
        }

        $data = [
            'authors' => $authors,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }

    // almacenar datos
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'El nombre de autores no puede ser vacio',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $author = Author::create([
            'name' => $request->name
        ]);

        if (!$author) {
            $data = [
                'message' => 'No se pudo crear autores',
                'status' => 500
            ];
            return response()->json($data, 500);
        }
        $data = [
            'author' => $author,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }

    // Buscar por id
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author){
            $data = [
                'message' => 'Author no encontrado',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }
        $data =[
            'author' => $author,
            'status' => 200
        ];
        return response()->json($data,$data['status']);
    }

    public function update(Request $request, $id)
    {
        //Verificar que existe el author
        $author = Author::find($id);

        if (!$author){
            $data = [
                'message' => 'Author no encontrado',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }

        $rules = $request->isMethod('patch')
            ?[
                'name' => 'sometimes|string|max:255'
            ]
            : [
                'name' => 'requiered|string|max:255'
            ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $data = [
                'message' => 'El nombre de autores no puede ser vacio',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        if ($request->has('name')) {
            $author->name = $request->name;
        }

        $author->save();

        $data = [
          'message' => 'author actualizado',
          'author' => $author,
          'status' => 200
        ];
        return response()->json($data, $data['status']);
    }
}
