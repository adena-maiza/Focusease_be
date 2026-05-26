<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // up untuk membuat tabel 
    public function up(): void
{
    Schema::create('alarms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->time('time');
        $table->string('label')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    // down untuk tabel dihapus 
    public function down(): void
    {
        Schema::dropIfExists('alarms');
    }
};
