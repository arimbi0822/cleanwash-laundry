<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pakaians', function (Blueprint $table) {
            $table->string('kondisi')->default('Normal')->change();
        });

        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            $table->string('jenis_kasus')->change();
            $table->integer('jumlah_barang')->default(1)->after('jenis_kasus');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_kerusakans', function (Blueprint $table) {
            $table->dropColumn('jumlah_barang');
        });
    }
};
