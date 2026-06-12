<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->string('kategori')->default('pengumuman')->after('judul');
        });

        DB::table('beritas')
            ->whereNull('kategori')
            ->update(['kategori' => 'pengumuman']);
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
