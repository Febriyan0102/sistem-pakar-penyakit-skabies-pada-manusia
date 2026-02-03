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
    Schema::create('diagnosas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_user');
        $table->unsignedBigInteger('hasil_penyakit_id')->nullable();
        $table->foreign('hasil_penyakit_id')->references('id')->on('penyakits')->nullOnDelete();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosas');
    }
};
