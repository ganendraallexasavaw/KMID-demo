<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_pendaftarans', function (Blueprint $table) {
            $table->date('wawancara_mulai')->nullable()->after('tanggal_selesai');
            $table->date('wawancara_selesai')->nullable()->after('wawancara_mulai');
            $table->date('pengumuman_tanggal')->nullable()->after('wawancara_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['wawancara_mulai', 'wawancara_selesai', 'pengumuman_tanggal']);
        });
    }
};
