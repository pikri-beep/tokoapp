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
    Schema::table('barangs', function (Blueprint $table) {
        $table->string('image')->nullable();
    });

    Schema::table('kategoris', function (Blueprint $table) {
        $table->string('image')->nullable();
    });

    Schema::table('suppliers', function (Blueprint $table) {
        $table->string('image')->nullable();
    });

    Schema::table('penjualans', function (Blueprint $table) {
        $table->string('image')->nullable();
    });
}

public function down()
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->dropColumn('image');
    });

    Schema::table('kategoris', function (Blueprint $table) {
        $table->dropColumn('image');
    });

    Schema::table('suppliers', function (Blueprint $table) {
        $table->dropColumn('image');
    });

    Schema::table('penjualans', function (Blueprint $table) {
        $table->dropColumn('image');
    });
}
};