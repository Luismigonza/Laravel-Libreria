<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Editorial;
use Illuminate\Support\Facades\Validator;

class EditorialController extends Controller
{
    public function index()
    {
        $editorial = Editorial::all();

        if ($editorial->isEmpty()) {
            $data = [
                'message' => 'No data found',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $data = [
            'editorial' => $editorial,
            'status' => 200
        ];
        return response()->json($data, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $editorial = Editorial::create([
            'name' => $request->name,
            'description' => $request->description
        ]);

        if (!$editorial) {
            $data = [
                'message' => 'No se pudo crear la editorial',
                'status' => 500
            ];
            return response()->json($data, 500);
        }
        $data = [
            'editorial' => $editorial,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }

    public function show($id)
    {
        $editorial = Editorial::find($id);

        if (!$editorial){
            $data = [
                'message' => 'editorial no encontrada',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }
        $data =[
            'editorial' => $editorial,
            'status' => 200
        ];
        return response()->json($data,$data['status']);
    }

    public function update(Request $request, $id)
    {
        //Verificar que existe el author
        $editorial = Editorial::find($id);

        if (!$editorial){
            $data = [
                'message' => 'editorial no encontrada',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }

        $rules = $request->isMethod('patch')
            ? [
                'name' => 'sometimes|string|max:255',
                'description' => 'sometimes|string|max:255'
            ]
            : [
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:255'
            ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        if ($request->has('name')) {
            $editorial->name = $request->name;
        }
        if ($request->has('description')) {
            $editorial->description = $request->description;
        }

        $editorial->save();

        $data = [
            'message' => 'editorial actualizado',
            'editorial' => $editorial,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }
}
