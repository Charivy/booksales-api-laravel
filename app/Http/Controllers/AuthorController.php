<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index(){
        $authors = Author::all();
        
        if ($authors->isEmpty()){
            return response()->json([
                "success"=>true,
                "message"=>"Resource Data not Found"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Resource",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request){
        // 1. Validator
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'bio' => 'required|string'
        ]);

        // 2. Check Validator Error
        if($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. Insert Data
        $author = Author::create([
            'name' => $request->name,
            'bio' => $request->bio
        ]);
        
        // 4. Response
        return response()->json([
            'success' => true,
            'message' => 'Resource added successfully!',
            'data' => $author
        ], 201);
    }

    public function show(string $id) {
        $author = Author::find($id);

        if(!$author){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get detail resource',
            'data' => $author
        ], 200);
    }

    public function update(string $id, Request $request){
        // 1. Mencari Data
        $author = Author::find($id);

        if (!$author){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        // 2. Validasi Data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'bio' => 'required|string'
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
            'bio' => $request->bio
        ];

        // 4. Update data baru ke database
        $author->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Resource updated successfully!',
            'data' => $author
        ], 200);
    }

    public function destroy(string $id) {
        $author = Author::find($id);

        if(!$author){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delete successful',
        ], 200);
    }
}