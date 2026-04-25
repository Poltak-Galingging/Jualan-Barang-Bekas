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
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['produk_id']);
            $table->unsignedBigInteger('produk_id')->nullable()->change();
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['produk_id']);
            $table->unsignedBigInteger('produk_id')->nullable(false)->change();
            $table->foreign('produk_id')->references('id')->on('produks')->onDelete('restrict');
        });
    }
};
