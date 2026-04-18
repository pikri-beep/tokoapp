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
    Schema::create('penjualans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('barang_id')->constrained()->cascadeOnDelete();
    $table->integer('jumlah');
    $table->integer('total');
    $table->enum('tipe',['masuk','keluar']);
    $table->timestamps();
});
}

public function down()
{
    Schema::dropIfExists('penjualans');
}
};