<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;

class TransactionsController extends Controller
{
    public function index() {
        $transactions = Transaction::with('User', 'Book')->get();

        if ($transactions->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Data tidak ditemukan",
            ],200);
        }

        // Kirim data 
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar semua buku',
            'data' => $transactions
        ]);
    }

    public function store(Request $request) {
        // 1. validator & cek validator
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validator error',
                'data' => $validator->errors()
            ], 422);
        }

        // 2. generate orderNumber -> unique | ORD-003
        $uniqueCode = "ORD-" . strtoupper(uniqid());

        // 3. ambil user yang sedang login & cek login (apakah ada data user?)
        $user = auth('api')->User();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User belum Login'
            ], 401);
        }

        // 4. mencari data buku dari request
        $book = Book::find($request->book_id);

        // 5. cek stok buku 
        if ($book->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok barang tidak cukup!'
            ], 400);
        }

        // 6. hitung total harga = price*quantity
        $totalAmount = $book->price * $request->quantity;

        // 7. mengurangi stok buku (update)
        $book->stock -= $request->quantity;
        $book->save();

        // 8. simpan data transaksi
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'book_id' => $request->book_id,
            'total_amount' => $totalAmount
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil!',
            'data' => $transactions
        ], 201);
    }

    public function show($id) {
        try {
            // Ambil data transaksi berdasarkan ID dengan relasi user & book
            $transaction = Transaction::with(['user', 'book'])->find($id);

            // Jika data tidak ditemukan
            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data transaksi tidak ditemukan',
                ], 404);
            }

            // Jika data ditemukan
            return response()->json([
                'success' => true,
                'message' => 'Data transaksi ditemukan',
                'data' => $transaction
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(string $id, Request $request) {
        $transactions = Transaction::findOrFail($id);
        $transactions->update($request->all());

        if (!$transactions) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'succes' => true,
            'message' =>'Data transaksi berhasil diperbarui',
        ], 200);
    }

    public function destroy(string $id){
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
        // hapus data transaksi
        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data transaksi berhasil dihapus!',
        ], 200);
    }
}
