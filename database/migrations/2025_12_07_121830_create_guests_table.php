<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();                     // 1. Nomor Urut (Otomatis)
            $table->string('name');           // 2. Nama Lengkap
            $table->string('institute');      // 3. Instansi/Organisasi
            $table->text('address')->nullable(); // 4. Alamat (Bisa panjang, boleh kosong)
            $table->string('phone');          // 5. Nomor HP
            $table->string('email')->nullable(); // 6. Email (Boleh kosong)
            $table->string('target_person');  // 8. Orang yang Dituju
            $table->string('purpose');        // 9. Tujuan Kunjungan
            $table->string('signature');      // 10. Tanda Tangan (Menyimpan nama file gambar)
            $table->dateTime('check_in');     // 7. Tanggal & Waktu (Otomatis)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
