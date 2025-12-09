<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use Illuminate\Support\Facades\Validator;

class GuestApiController extends Controller
{
    // 1. GET: Ambil semua data tamu (JSON)
    public function index()
    {
        $guests = Guest::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Tamu',
            'data'    => $guests
        ], 200);
    }

    // 2. POST: Simpan tamu baru (JSON)
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'institute' => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'purpose'   => 'required|string',
            'target_person' => 'required|string',
            'signature' => 'required', // Base64 string
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi Gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Proses Simpan Tanda Tangan (Decode Base64)
        $image_parts = explode(";base64,", $request->signature);
        
        // Cek format base64 valid atau tidak
        if (count($image_parts) < 2) {
             return response()->json(['success' => false, 'message' => 'Format tanda tangan salah'], 400);
        }

        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'ttd_' . uniqid() . '.' . $image_type;
        $path = public_path() . '/signatures/' . $fileName;

        // Buat folder jika belum ada
        if (!file_exists(public_path() . '/signatures')) {
            mkdir(public_path() . '/signatures', 0777, true);
        }

        file_put_contents($path, $image_base64);

        // Simpan ke Database
        $guest = Guest::create([
            'name' => $request->name,
            'institute' => $request->institute,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'target_person' => $request->target_person,
            'purpose' => $request->purpose,
            'signature' => $fileName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Tamu Berhasil Disimpan',
            'data'    => $guest
        ], 201);
    }
}