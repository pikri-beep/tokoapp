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
    Schema::table('users', function (Blueprint $table) {

        if (!Schema::hasColumn('users', 'desc')) {
            $table->text('desc')->nullable();
        }

        if (!Schema::hasColumn('users', 'photo')) {
            $table->string('photo')->nullable();
        }

    });
}
    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['desc','photo']);
    });
}
};