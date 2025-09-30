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
        Schema::create('usulan_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faskes_id')->constrained('faskes')->onDelete('cascade');
            $table->json('usulan')->nullable(); // terampil/ahli_pertama/ahli_muda
            $table->integer('usulan_total')->default(0);
            $table->string('mhpk')->nullable();
            $table->string('status')->default('Tersimpan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usulan_submissions');
    }
};
