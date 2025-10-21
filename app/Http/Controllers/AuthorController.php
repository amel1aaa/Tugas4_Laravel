<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index(){
        $authors = Author::all();

        if ($authors->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Data tidak ditemukan",
            ],200);
        }

        //kirim data
        return response()->json([
            'status' => 'success',
            'message' => 'Data author berhasil diambil',
            'data' => $authors,
        ],200);
    }

    public function store(Request $request){
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|string|max:50',
            'photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'bio' => 'required|string',
        ]);

        // 2. Cek Validator error
        if ($validator->fails()) {
            return response()->json([
                'succes' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. upload image
        $path = $request->file('photo')->store('authors','public');

        // 4. insert Data
        $Author = Author::create([
            'id' => $request->id,
            'name' => $request->name,
            'photo' => $path,
            'bio' => $request->bio,
        ]);

        // 5. response
        return response()->json([
            'succes' => true,
            'message' =>'Author added successfully',
        ], 201);
    }

    public function show(string $id){
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        return response()->json([
            'succes' => true,
            'message' => 'Get detail resource',
            'data' => $author
        ], 200);
    }

    public function update(string $id, Request $request) {
        //1. mencari data
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }

        //2. validator
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'bio' => 'required|string',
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
            'name' => $request->name,
            'bio' => $request->bio,
        ];
        
        //4. handle image (upload & delete image)
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('authors','public'); 

            if ($author->photo) {
                Storage::disk('public')->delete('authors/' .$author->photo);
            }
            $data['photo'] = $path->hasName();
        }

        //5. update data baru ke database
        $author->update($data);

        return response()->json([
            'succes' => true,
            'message' =>'Author updated successfully!',
        ], 200);        
    }
    
    public function destroy(string $id){
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found'
            ], 404);
        }
        if ($author->photo){
            //delete from storage
            Storage::disk('public')->delete('author/' .$author->photo);
        }

        $author->delete();
        return response()->json([
            'success' => false,
            'message' => 'Delete resource successfully'
        ]);
    }
    
}