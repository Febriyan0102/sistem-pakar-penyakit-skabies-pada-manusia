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
    Schema::create('diagnosa_details', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('diagnosa_id');
        $table->unsignedBigInteger('gejala_id');
        $table->foreign('diagnosa_id')->references('id')->on('diagnosas')->cascadeOnDelete();
        $table->foreign('gejala_id')->references('id')->on('gejalas')->cascadeOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosa_details');
    }
};
