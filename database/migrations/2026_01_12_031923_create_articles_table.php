<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('articles', function (Blueprint $table) {
        $table->id();
        $table->string('judul');            // [cite: 20]
        $table->text('isi');                // [cite: 20]
        $table->date('tanggal_publikasi');  // [cite: 20]
        $table->string('penulis');          // [cite: 20]
        $table->string('gambar')->nullable(); // Tambahan agar blog lebih menarik
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
