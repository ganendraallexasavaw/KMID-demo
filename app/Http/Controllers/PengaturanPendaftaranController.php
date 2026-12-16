<?php

namespace App\Http\Controllers;

use App\Models\PengaturanPendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanPendaftaranController extends Controller
{
    public function edit(): View
    {
        return view('admin.pengaturan-pendaftaran', [
            'pengaturan' => PengaturanPendaftaran::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'is_open' => ['required', 'boolean'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan_oprec' => ['nullable', 'string', 'max:1000'],
            'wawancara_mulai' => ['nullable', 'date'],
            'wawancara_selesai' => ['nullable', 'date', 'after_or_equal:wawancara_mulai'],
            'keterangan_wawancara' => ['nullable', 'string', 'max:1000'],
            'pengumuman_tanggal' => ['nullable', 'date'],
            'keterangan_pengumuman' => ['nullable', 'string', 'max:1000'],
            'persyaratan' => ['nullable', 'string', 'max:5000'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai oprec harus sama dengan atau setelah tanggal mulai.',
            'wawancara_selesai.after_or_equal' => 'Tanggal selesai wawancara harus sama dengan atau setelah tanggal mulai wawancara.',
        ]);

        PengaturanPendaftaran::current()->update($validated);

        return back()->with('success', 'Pengaturan pendaftaran berhasil disimpan.');
    }
}
