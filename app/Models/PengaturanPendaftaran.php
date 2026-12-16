<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan open recruitment (satu baris saja).
 * Periode berlangsung = dibuka DAN hari ini di antara tanggal mulai dan selesai.
 */
class PengaturanPendaftaran extends Model
{
    public const DEFAULT_PERSYARATAN = "1. Mahasiswa aktif Universitas Gadjah Mada.\n2. Menggunakan email UGM yang aktif.\n3. Mengisi data pendaftaran dengan lengkap.\n4. Melampirkan CV dan motivasi singkat.\n5. Bersedia mengikuti tahapan seleksi KMID.";

    public const DEFAULT_KETERANGAN_OPREC = 'Pengisian formulir identitas diri, pengunggahan CV kreatif, serta dokumen portofolio karya awal melalui tautan resmi.';

    public const DEFAULT_KETERANGAN_WAWANCARA = 'Diskusi mendalam bersama BPH seputar motivasi, komitmen waktu, serta peninjauan teknis hasil pengerjaan case study.';

    public const DEFAULT_KETERANGAN_PENGUMUMAN = 'Pengumuman resmi status baru KMID 2025 dilanjutkan dengan First Gathering & Onboarding ekosistem kerja inovatif.';

    protected $fillable = [
        'is_open',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan_oprec',
        'wawancara_mulai',
        'wawancara_selesai',
        'keterangan_wawancara',
        'pengumuman_tanggal',
        'keterangan_pengumuman',
        'persyaratan',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'wawancara_mulai' => 'date',
            'wawancara_selesai' => 'date',
            'pengumuman_tanggal' => 'date',
        ];
    }

    public static function current(): self
    {
        // Tabel belum dimigrasi: anggap pendaftaran dibuka tanpa batas tanggal.
        if (! Schema::hasTable('pengaturan_pendaftarans')) {
            return new self(['is_open' => true, 'persyaratan' => self::DEFAULT_PERSYARATAN]);
        }

        return self::query()->first()
            ?? self::create(['is_open' => true, 'persyaratan' => self::DEFAULT_PERSYARATAN]);
    }

    public function isBerlangsung(?CarbonInterface $now = null): bool
    {
        $today = ($now ?? now())->copy()->startOfDay();

        if (! $this->is_open) {
            return false;
        }
        if ($this->tanggal_mulai && $today->lt($this->tanggal_mulai->copy()->startOfDay())) {
            return false;
        }
        if ($this->tanggal_selesai && $today->gt($this->tanggal_selesai->copy()->startOfDay())) {
            return false;
        }

        return true;
    }

    /** Alasan singkat kalau periode tidak berlangsung. */
    public function alasanTutup(?CarbonInterface $now = null): ?string
    {
        if ($this->isBerlangsung($now)) {
            return null;
        }
        $today = ($now ?? now())->copy()->startOfDay();
        if ($this->is_open && $this->tanggal_mulai && $today->lt($this->tanggal_mulai)) {
            return 'Pendaftaran baru dibuka '.$this->tanggal_mulai->locale('id')->translatedFormat('j F Y').'.';
        }

        return 'Periode pendaftaran sudah ditutup.';
    }

    public function tanggalSelesaiLabel(): ?string
    {
        return $this->tanggal_selesai?->locale('id')->translatedFormat('j F Y');
    }

    public function jadwalOprecLabel(): string
    {
        return $this->formatRentangTanggal($this->tanggal_mulai, $this->tanggal_selesai, 'Segera diumumkan');
    }

    public function jadwalWawancaraLabel(): string
    {
        return $this->formatRentangTanggal($this->wawancara_mulai, $this->wawancara_selesai, 'Segera diumumkan');
    }

    public function jadwalPengumumanLabel(): string
    {
        return $this->pengumuman_tanggal
            ? $this->pengumuman_tanggal->locale('id')->translatedFormat('j F Y')
            : 'Segera diumumkan';
    }

    public function keteranganOprec(): string
    {
        return $this->keterangan_oprec ?: self::DEFAULT_KETERANGAN_OPREC;
    }

    public function keteranganWawancara(): string
    {
        return $this->keterangan_wawancara ?: self::DEFAULT_KETERANGAN_WAWANCARA;
    }

    public function keteranganPengumuman(): string
    {
        return $this->keterangan_pengumuman ?: self::DEFAULT_KETERANGAN_PENGUMUMAN;
    }

    private function formatRentangTanggal(?CarbonInterface $mulai, ?CarbonInterface $selesai, string $fallback): string
    {
        if ($mulai && $selesai) {
            $start = $mulai->copy()->locale('id');
            $end = $selesai->copy()->locale('id');

            if ($start->isSameDay($end)) {
                return $start->translatedFormat('j F Y');
            }
            if ($start->isSameMonth($end) && $start->isSameYear($end)) {
                return $start->format('j') . '–' . $end->translatedFormat('j F Y');
            }
            if ($start->isSameYear($end)) {
                return $start->translatedFormat('j F') . ' – ' . $end->translatedFormat('j F Y');
            }

            return $start->translatedFormat('j F Y') . ' – ' . $end->translatedFormat('j F Y');
        }

        if ($mulai) {
            return 'Mulai ' . $mulai->copy()->locale('id')->translatedFormat('j F Y');
        }

        if ($selesai) {
            return 'Sampai ' . $selesai->copy()->locale('id')->translatedFormat('j F Y');
        }

        return $fallback;
    }
}
