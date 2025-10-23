<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use Illuminate\Support\Facades\Validator;

class GenresController extends Controller
{
    public function index(){
       $genres = Genre::all();
        
        if ($genres->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Data tidak ditemukan",
            ],200);
        }

       //kirim data
       return response()->json([
        'succes' => 'true',
        'message' => 'Data genre berhasil diambil',
        'data' => $genres
        ],200); 
    }

    public function store(Request $request){
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|string|max:50',
            'description' => 'required|string',
        ]);

        // 2. Cek Validator error
        if ($validator->fails()) {
            return response()->json([
                'succes' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 4. insert Data
        $Genre = Genre::create([
            'id' => $request->id,
            'name' =>$request->name,
            'description' => $request->description,
        ]);

        // 5. response
        return response()->json([
            'succes' => true,
            'message' =>'Genres added successfully',
        ], 201);
    }

    public function show(string $id){
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'succes' => true,
            'message' => 'Get detail resource',
            'data' => $genre
        ], 200);
    }

    public function update(string $id, Request $request) {
        //1. mencari data
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        //2. validator
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|string|max:50',
            'description' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'succes' => false,
                'message' => $validator->errors()
            ], 422);
        }

        //3.siapkan data yang ingin diupdate
        $data = [
            'id' => $request->id,
            'name' =>$request->name,
            'description' => $request->description,
        ];

        //4. update data baru ke database
        $genre->update($data);

        return response()->json([
            'succes' => true,
            'message' =>'Genre updated successfully!',
        ], 200);
    }


    public function destroy(string $id){
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        $genre->delete();
    }
}