<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index(){
        $transactions = Transaction::with('user', 'book')->get();

        if ($transactions->isEmpty()){
            return response()->json([
                "success"=>true,
                "message"=>"Resource Data not Found"
            ], 200);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Resource",
            "data" => $transactions
        ], 200);
    }

    public function show($id){
        $transaction = Transaction::with('user', 'book')->find($id);

        if (!$transaction) {
        return response()->json([
            "success" => false,
            "message" => "Resource Data not Found"
        ], 404);
    }

        return response()->json([
            "success" => true,
            "message" => "Get Resource By ID",
            "data" => $transaction
        ], 200);
    }

    public function store(Request $request){
        // 1. Validator dan cek validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => $validator->errors()
            ], 422);
        }

        // 2. Generate orderNumber -> Unique | ORD-xxxx
        $uniqueCode = "ORD-" . strtoupper(uniqid());

        // 3. Ambil user yang sedang login & cek login (apakah ada data user?)
        $user = auth('api')->user();

        if(!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // 4. Mencari data buku dari request
        $book = Book::find($request->book_id);

        // 5. Cek stok buku
        if($book->stock < $request->quantity){
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock!'
            ], 400);
        }

        // 6. Hitung total harga = price * quantity
        $totalAmount = $book->price * $request->quantity;

        // 7. Kurangi stok buku (update)
        $book->stock -= $request->quantity;
        $book->save();

        // 8. Simpan data transaksi
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $book->id,
            'total_amount' => $totalAmount
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'data' => $transactions
        ], 201);
    }

    public function update(string $id, Request $request){
        // 1. Mencari Data
        $transaction = Transaction::find($id);

        if (!$transaction){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }

        // 2. Validasi Data
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1'
        ]);

        if($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        // 3. Ambil data buku untuk menghitung harga baru
        $book = Book::find($request->book_id);
        $totalAmount = $book->price * $request->quantity;

        // 4. Siapkan data yang ingin diupdate
        $data = [
            'book_id' => $request->book_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount
        ];

        // 4. Update data baru ke database
        $transaction->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Resource updated successfully!',
            'data' => $transaction
        ], 200);
    }

    public function destroy(string $id) {
        $transaction = Transaction::find($id);

        if(!$transaction){
            return response()->json([
                'success' => false,
                'message' => 'Resource not Found'
            ], 404);
        }
        
        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delete successful',
        ], 200);
    }
}
