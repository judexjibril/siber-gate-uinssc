<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('parking_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('civitas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->nullOnDelete();
            $table->string('nama_pengendara');
            $table->string('plat_nomor', 30)->nullable()->index();
            $table->enum('jenis_kendaraan', ['motor', 'mobil'])->default('motor');
            $table->enum('tipe_pengguna', ['civitas', 'tamu'])->default('civitas')->index();
            $table->dateTime('waktu_masuk')->index();
            $table->dateTime('waktu_keluar')->nullable()->index();
            $table->enum('status', ['IN', 'OUT'])->default('IN')->index();
            $table->foreignId('manual_override_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('parking_logs');
    }
};
