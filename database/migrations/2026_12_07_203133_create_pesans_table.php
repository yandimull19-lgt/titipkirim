<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pesans')) {
            Schema::create('pesans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('titipan_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('nama_pengirim', 100)->nullable();
                $table->string('peran_pengirim', 30)->default('pengirim');
                $table->text('isi_pesan');
                $table->boolean('dibaca')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesans');
    }
};