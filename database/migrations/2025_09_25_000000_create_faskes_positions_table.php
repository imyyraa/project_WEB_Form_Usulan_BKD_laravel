<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('faskes_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faskes_id');
            $table->string('nama_jabatan');

            // desk kebutuhan per jenjang
            $table->integer('desk_terampil')->default(0);
            $table->integer('desk_ahli_pertama')->default(0);
            $table->integer('desk_ahli_muda')->default(0);

            // ABK calculation (per jenjang)
            $table->integer('abk_terampil')->default(0);
            $table->integer('abk_ahli_pertama')->default(0);
            $table->integer('abk_ahli_muda')->default(0);

            // perhitungan kebutuhan (PPPK, PNS, total ASN)
            $table->integer('calc_pppk')->default(0);
            $table->integer('calc_pns')->default(0);
            $table->integer('calc_total_asn')->default(0);

            // eksisting (non ASN and per jenjang display counts). Store numeric totals for simplicity
            $table->integer('existing_non_asn')->default(0);
            $table->integer('existing_terampil')->default(0);
            $table->integer('existing_ahli_pertama')->default(0);
            $table->integer('existing_ahli_muda')->default(0);

            $table->timestamps();

            $table->foreign('faskes_id')->references('id')->on('faskes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('faskes_positions');
    }
};
