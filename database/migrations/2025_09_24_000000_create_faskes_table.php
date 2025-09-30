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
        Schema::create('faskes', function (Blueprint $table) {
            $table->id();
            $table->string('provinsi')->nullable();
            $table->string('kode_faskes')->nullable()->index();
            $table->string('nama_faskes')->nullable();
            $table->string('tipe_faskes')->nullable();
            $table->json('formasi')->nullable();
            $table->json('desk_kebutuhan')->nullable();
            $table->string('status_desk')->default('Terbuka'); // Terbuka | Tertutup
            $table->string('status_usulan')->default('Terbuka'); // Terbuka | Tertutup | Terkirim
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faskes');
    }
};
