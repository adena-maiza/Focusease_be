<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   //menambahkan kolom-kolom ke tabel music
    public function up(): void 
{
    Schema::create('music', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('artist')->nullable();
        $table->string('url_audio');
        $table->integer('duration')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('music');
    }
};
