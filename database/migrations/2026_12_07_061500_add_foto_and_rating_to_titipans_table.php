<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('titipans', function (Blueprint $table) {
            if (!Schema::hasColumn('titipans', 'foto_barang')) {
                $table->string('foto_barang')->nullable();
            }
            if (!Schema::hasColumn('titipans', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable();
            }
            if (!Schema::hasColumn('titipans', 'ulasan')) {
                $table->text('ulasan')->nullable();
            }
            if (!Schema::hasColumn('titipans', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('titipans', function (Blueprint $table) {$cols = array_filter(['foto_barang', 'rating', 'ulasan'], fn ($c) => Schema::hasColumn('titipans',$c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};