<?php

namespace App\Http\Controllers;

use App\Models\Kepengurusan;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(Request $request)
    {
        // Hanya periode yang punya pengurus berstatus Dipublikasikan
        $periods = Kepengurusan::availablePeriods(publishedOnly: true);

        // Default: periode terbaru
        $selectedPeriod = $periods->first();

        // ?periode=Periode 2025/2026 - 2026/2027 (persis) atau ?periode=2025 (tahun mulai)
        if ($requestedPeriod = trim((string) $request->input('periode', ''))) {
            if ($periods->contains($requestedPeriod)) {
                $selectedPeriod = $requestedPeriod;
            } elseif (ctype_digit($requestedPeriod)) {
                $startYear = (int) $requestedPeriod;
                $matchedPeriod = $periods->first(
                    fn (string $period): bool => Kepengurusan::startYearOf($period) === $startYear
                );
                if ($matchedPeriod) {
                    $selectedPeriod = $matchedPeriod;
                }
            }
        }

        $members = $selectedPeriod
            ? Kepengurusan::published()->forPeriod($selectedPeriod)->ordered()->get()
            : collect();

        $pembina = $members->where('group', Kepengurusan::GROUP_PEMBINA)->values();
        $bph = $members->where('group', Kepengurusan::GROUP_BPH)->values();
        $kadiv = $members->where('group', Kepengurusan::GROUP_DIVISI)->values();

        return view('about', compact('periods', 'selectedPeriod', 'pembina', 'bph', 'kadiv'));
    }

    public function joinKMID()
    {
        $divisis = \App\Models\Divisi::query()->active()->ordered()->get();
        $persyaratans = \App\Models\Persyaratan::published()
            ->orderBy('id')
            ->get()
            ->keyBy('division');
        $activeGuidebook = \App\Models\Guidebook::where('is_active', true)
            ->latest('id')
            ->first();
        $pengaturan = \App\Models\PengaturanPendaftaran::current();

        return view('joinKMID', compact('divisis', 'persyaratans', 'activeGuidebook', 'pengaturan'));
    }

    public function downloadGuidebook()
    {
        $guidebook = \App\Models\Guidebook::where('is_active', true)
            ->latest('id')
            ->first();

        if (! $guidebook || ! \Illuminate\Support\Facades\Storage::disk('public')->exists($guidebook->file_path)) {
            abort(404, 'Guidebook belum tersedia.');
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download(
            $guidebook->file_path,
            $guidebook->file_name ?: 'Guidebook-KMID.pdf'
        );
    }
}
