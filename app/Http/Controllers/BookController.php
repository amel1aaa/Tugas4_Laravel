<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class BookController extends Controller
{
    public function index()
    {
        // Ambil semua data buku beserta relasi author & genre
        $books = Book::with(['author', 'genre'])->get();

        if ($books->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Data tidak ditemukan",
            ],200);
        }

        // Kirim data 
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar semua buku',
            'data' => $books
        ]);
    }

    public function store(Request $request){
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id'
        ]);

        // 2. Cek Validator error
        if ($validator->fails()) {
            return response()->json([
                'succes' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. upload image
        $path = $request->file('cover_photo')->store('books','public');

        // 4. insert Data
        $Book = Book::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'cover_photo' => $path,
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ]);

        // 5. response
        return response()->json([
            'succes' => true,
            'message' =>'Book added successfully',
        ], 201);
    }

    public function show(string $id){
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'succes' => true,
            'message' => 'Get detail resource',
            'data' => $book
        ], 200);
    }

    public function update(string $id, Request $request) {
        //1. mencari data
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        //2. validator
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'cover_photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'genre_id' => 'required|exists:genres,id',
            'author_id' => 'required|exists:authors,id'
        ]);
        
        //3.siapkan data yang ingin diupdate
        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'genre_id' => $request->genre_id,
            'author_id' => $request->author_id,
        ];

        //4. handle image (upload & delete image)
        if ($request->hasFile('photo')) {
            $path = $request->file('cover_photo')->store('books','public'); 

            if ($author->photo) {
                Storage::disk('public')->delete('books/' .$book->cover_photo);
            }
            $data['cover_photo'] = $path->hasName();
        }

        //5. update data baru ke database
        $book->update($data);

        return response()->json([
            'succes' => true,
            'message' =>'Author updated successfully!',
        ], 200);
    }


    public function destroy(string$id){
        $book = Book::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }
        if ($book->cover_photo){
            //delete from storage
            Storage::disk('public')->delete('books/' .$book->cover_photo);
        }

        $book->delete();
        return response()->json([
            'success' => false,
            'message' => 'Delete resource successfully'
        ]);
    }
}