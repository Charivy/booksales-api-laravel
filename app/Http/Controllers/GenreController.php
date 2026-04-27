<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function index() {
        $genres = Genre::all();
        
        if ($genres->isEmpty()){
            return response()->json([
                "success"=>true,
                "message"=>"Resource Data not Found"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Resource",
            "data" => $genres
        ], 200);
    }

    public function store(Request $request){
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string'
        ]);

        // 2. Check Validator Error
        if($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 4. Insert Data
        $genre = Genre::create([
            'name' => $request->name,
            'description' => $request->description
        ]);
        
        // 5. Response
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully!',
            'data' => $genre
        ], 201);
    }

    public function show(string $id) {
        $genre = Genre::find($id);

        if(!$genre){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $genre
        ], 200);
    }

    public function update(string $id, Request $request){
        // 1. Mencari Data
        $genre = Genre::find($id);

        if (!$genre){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        // 2. Validasi Data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'required|string'
        ]);

        if($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. Siapkan data yang ingin diupdate
        $data = [
            'name' => $request->name,
            'description' => $request->description
        ];

        // 4. Update data baru ke database
        $genre->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Resource updated successfully!',
            'data' => $genre
        ], 200);
    }

    public function destroy(string $id) {
        $genre = Genre::find($id);

        if(!$genre){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        $genre->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delete successful',
        ], 200);
    }
}
