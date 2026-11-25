<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('civitas_id')->constrained('users')->onDelete('cascade');
            $table->string('plat_nomor', 20)->index()->comment('Contoh: B 1234 XYZ');
            $table->enum('jenis_kendaraan', ['motor', 'mobil'])->default('motor');
            $table->string('brand_model')->nullable()->comment('Merk/Tipe misal Vario 160 / Avanza');
            $table->string('color', 30)->nullable();
            $table->boolean('is_primary')->default(true)->comment('Kendaraan utama untuk auto-gate QR');
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->timestamps();

            $table->index('jenis_kendaraan');
            $table->index('is_primary');
        });
    }

    public function down(): void {
        Schema::dropIfExists('vehicles');
    }
};
