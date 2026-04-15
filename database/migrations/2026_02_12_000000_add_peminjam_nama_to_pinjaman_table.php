<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->string('peminjam_nama')->nullable()->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('pinjaman', function (Blueprint $table) {
            $table->dropColumn('peminjam_nama');
        });
    }
};
