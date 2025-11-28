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
        Schema::create('sepedas', function (Blueprint $table) {
            $table->id('id_sepeda');
            $table->string('tipe_sepeda');
            $table->float('harga');
            $table->text('gambar');
            $table->string('berat');
            $table->string('ukuran');
            $table->text('keterangan');
            $table->integer('id_kategori');
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sepedas');
    }
};
