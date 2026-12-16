<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_pendaftarans', function (Blueprint $table) {
            $table->text('keterangan_oprec')->nullable()->after('tanggal_selesai');
            $table->text('keterangan_wawancara')->nullable()->after('wawancara_selesai');
            $table->text('keterangan_pengumuman')->nullable()->after('pengumuman_tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['keterangan_oprec', 'keterangan_wawancara', 'keterangan_pengumuman']);
        });
    }
};
