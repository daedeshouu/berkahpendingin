<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->boolean('boleh_desimal')->default(false)->after('satuan');
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->decimal('stok', 10, 1)->default(0)->change();
        });

        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->decimal('jumlah', 10, 1)->change();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->unsignedInteger('jumlah')->change();
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->unsignedInteger('stok')->default(0)->change();
        });

        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('boleh_desimal');
        });
    }
};