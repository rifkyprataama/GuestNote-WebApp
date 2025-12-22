<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GuestController extends Controller
{
    public function create()
    {
        return view('guest-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'institute' => 'required|string',
            'address' => 'nullable|string',
            'phone' => 'required|string',
            'email' => 'nullable|email',
            'target_person' => 'required|string',
            'purpose' => 'required|string',
            'signature' => 'required', // Wajib ada tanda tangan
        ]);

        // LOGIKA SIMPAN TANDA TANGAN
        $fileName = null;
        if ($request->signature) {
            // 1. Ambil data base64 (coretan)
            $image_parts = explode(";base64,", $request->signature);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_base64 = base64_decode($image_parts[1]);

            // 2. Buat nama file unik (ttd_waktu.png)
            $fileName = 'ttd_' . uniqid() . '.png';
            
            // 3. Simpan ke folder public/signatures
            $path = public_path() . '/signatures/' . $fileName;
            
            // Pastikan folder ada, kalau belum buat dulu
            if (!file_exists(public_path() . '/signatures')) {
                mkdir(public_path() . '/signatures', 0777, true);
            }
            
            file_put_contents($path, $image_base64);
        }

        // Simpan ke Database
        Guest::create([
            'name' => $validated['name'],
            'institute' => $validated['institute'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'target_person' => $validated['target_person'],
            'purpose' => $validated['purpose'],
            'signature' => $fileName, // Simpan nama filenya saja
            'check_in' => now(),
        ]);

        return redirect()->route('guest.form')->with('success', 'Check-in Berhasil! Data tersimpan.');
    }

    public function index()
    {
        // 1. Data Tamu (List)
        $guests = Guest::latest()->get();

        // 2. Data Grafik (7 Hari)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->isoFormat('dddd'); // Senin, Selasa...
            $chartData[] = Guest::whereDate('check_in', $date)->count();
        }

        return view('dashboard', compact('guests', 'chartLabels', 'chartData'));
    }

    // 4. FORM EDIT (TAMPILKAN DATA LAMA)
    public function edit($id)
    {
        $guest = Guest::findOrFail($id);
        return view('guest-edit', compact('guest'));
    }

    // 5. UPDATE (SIMPAN PERUBAHAN)
    public function update(Request $request, $id)
    {
        // Validasi input (Tanda tangan tidak diupdate di sini)
        $request->validate([
            'name' => 'required|string',
            'institute' => 'required|string',
            'phone' => 'required|string',
            'target_person' => 'required|string',
            'purpose' => 'required|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
        ]);

        $guest = Guest::findOrFail($id);

        // Update data text saja
        $guest->update([
            'name' => $request->name,
            'institute' => $request->institute,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'target_person' => $request->target_person,
            'purpose' => $request->purpose,
        ]);

        return redirect()->route('dashboard')->with('success', 'Data tamu berhasil diperbarui!');
    }

    // 6. HAPUS DATA (DESTROY)
    public function destroy($id)
    {
        $guest = Guest::findOrFail($id);

        // Hapus file tanda tangan jika ada (biar hemat penyimpanan)
        if ($guest->signature && file_exists(public_path('signatures/' . $guest->signature))) {
            unlink(public_path('signatures/' . $guest->signature));
        }

        // Hapus data dari database
        $guest->delete();

        return redirect()->route('dashboard')->with('success', 'Data tamu berhasil dihapus!');
    }
}