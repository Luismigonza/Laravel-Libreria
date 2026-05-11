<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Editorial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();

        if ($books->isEmpty()) {
            $data = [
                'message' => 'No se encontraron libros',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }

        $data = [
            'books' => $books,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'author_id' => 'required|integer|exists:authors,id',
            'editorial_id' => 'required|integer|exists:editorials,id'
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error al validar los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data, 400);
        }

        $books = Book::create([
            'title' => $request->title,
            'description' => $request->description,
            'author_id' => $request->author_id,
            'editorial_id' => $request->editorial_id
        ]);

        if (!$books) {
            $data = [
                'message' => 'No se pudo crear el libro',
                'status' => 500
            ];
            return response()->json($data, 500);
        }
        $data = [
            'book' => $books,
            'status' => 200
        ];
        return response()->json($data, $data['status']);
    }

    public function show($id)
    {
        $books = Book::find($id);

        if (!$books){
            $data = [
                'message' => 'Libro no encontrado',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }
        $data =[
            '$book' => $books,
            'status' => 200
        ];
        return response()->json($data,$data['status']);
    }

    public function update(Request $request, $id)
    {
        $books = Book::find($id);

        if (!$books){
            $data = [
                'message' => 'Libro no encontrado',
                'status' => 404
            ];
            return response()->json($data, $data['status']);
        }

        $rules = $request->isMethod('patch')
            ? [
                'title' => 'sometimes|string|max:255',
                'description' => 'sometimes|string|max:255',
                'author_id' => 'sometimes|integer|exists:authors,id',
                'editorial_id' => 'sometimes|integer|exists:editorials,id'
            ]
            : [
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:255',
                'author_id' => 'required|integer|exists:authors,id',
                'editorial_id' => 'required|integer|exists:editorials,id'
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

        if ($request->has('title')) {
            $books->title = $request->title;
        }

        if ($request->has('description')) {
            $books->description = $request->description;
        }

        if ($request->has('author_id')) {
            $books->author_id = $request->author_id;
        }

        if ($request->has('editorial_id')) {
            $books->editorial_id = $request->editorial_id;
        }

        $books->save();

        $data = [
          'message' => 'Libro actualizado',
          'book' => $books,
          'status' => 200
        ];
        return response()->json($data, $data['status']);
    }
}
