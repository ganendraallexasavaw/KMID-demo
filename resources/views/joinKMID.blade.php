<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Join KMID | Komunitas Mahasiswa Inovasi Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-x-clip bg-white font-sans text-[#1F1F1F] antialiased selection:bg-[#004ADA] selection:text-white">
    <main>
        <section id="home"
            class="relative isolate z-[1] flex min-h-[50.3vw] flex-col items-center justify-center overflow-x-clip px-4 pb-8 pt-20 sm:px-6 sm:pt-24">
            <div aria-hidden="true"
                class="absolute inset-0 -z-20 bg-[url('/images/desainKMID/Hi-fi-design/ornamentBackground.png')] bg-cover bg-top-left bg-no-repeat [-webkit-mask-image:radial-gradient(ellipse_58%_95%_at_0%_42%,#000_15%,transparent_100%)] [mask-image:radial-gradient(ellipse_58%_95%_at_0%_42%,#000_15%,transparent_100%)]">
            </div>
            <div aria-hidden="true"
                class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_31vw_10.5vw_at_48%_6.4vw,rgba(0,74,218,0.42)_0%,rgba(0,74,218,0.2)_45%,rgba(0,74,218,0)_100%)]">
            </div>

            <img src="{{ asset('images/desainKMID/Hi-fi-design/Rectangle 2762.svg') }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute left-[9.7vw] top-[13.3vw] z-[1] h-auto w-[32vw] max-w-none select-none md:w-[21.2vw]">
            <img src="{{ asset('images/desainKMID/Hi-fi-design/Star 3.svg') }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute left-[63.3vw] top-[24.3vw] z-[1] h-auto w-[22vw] max-w-none select-none md:w-[14vw]">

            @include('layouts.navbar')

            <div class="relative z-10 mx-auto w-full max-w-6xl text-center">
                <h1 class="text-3xl font-bold leading-[1.12] tracking-tight text-[#1F1F1F] sm:text-4xl md:text-5xl lg:text-7xl">
                    Bangun Masa Depan <span class="text-[#004ADA]">Inovasi</span><br class="hidden sm:inline">
                    <span class="text-[#004ADA]">Digital</span> Bersama <span class="text-[#FEA515]">KMID</span>
                </h1>

                <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-[#24416D] sm:text-base lg:text-lg">
                    Menghadirkan solusi teknologi berdampak dan memborong prestasi nasional untuk almamater dan Indonesia.
                </p>

                <div class="mt-6 flex flex-wrap justify-center gap-3 sm:gap-5">
                    <a href="{{ route('oprec') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#FEA515] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#EE9401] sm:px-6 sm:text-sm">
                        Daftar Sekarang
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                    <a href="#timeline"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#004ADA] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#003FBA] sm:px-6 sm:text-sm">
                        Lihat Alur &amp; Persyaratan
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 5v14m-7-7 7 7 7-7" />
                        </svg>
                    </a>
                </div>

                <div class="mx-auto mt-5 grid max-w-6xl grid-cols-3 gap-3 sm:mt-8 sm:gap-6">
                    <div class="flex min-h-24 flex-col justify-center rounded-2xl border border-slate-100 bg-white/90 px-3 py-4 shadow-sm sm:min-h-28 sm:px-6 sm:py-5">
                        <p class="text-xl font-bold text-[#004ADA] sm:text-2xl lg:text-3xl">{{ $divisis->count() }}</p>
                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">Divisi Peminatan</p>
                    </div>
                    <div class="flex min-h-24 flex-col justify-center rounded-2xl border border-slate-100 bg-white/90 px-3 py-4 shadow-sm sm:min-h-28 sm:px-6 sm:py-5">
                        <p class="text-xl font-bold text-[#FEA515] sm:text-2xl lg:text-3xl">100%</p>
                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">Mentoring</p>
                    </div>
                    <div class="flex min-h-24 flex-col justify-center rounded-2xl border border-slate-100 bg-white/90 px-3 py-4 shadow-sm sm:min-h-28 sm:px-6 sm:py-5">
                        <p class="text-xl font-bold text-[#004ADA] sm:text-2xl lg:text-3xl">UGM</p>
                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">Mahasiswa D4 &amp; S1</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="relative isolate overflow-hidden bg-[#F4F7FF]">
            <img src="{{ asset('images/desainKMID/Hi-fi-design/Star 2 (1).png') }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute right-[-8vw] top-[29%] z-0 w-[clamp(120px,14vw,280px)] opacity-60 blur-[5px]">
            <img src="{{ asset('images/desainKMID/Hi-fi-design/Star 2 (1).png') }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute bottom-[5%] left-[-8vw] z-0 w-[clamp(200px,67vw,350px)] opacity-60 blur-[5px]">

            <section id="timeline" class="relative z-10 px-4 pb-10 pt-12 sm:px-6 sm:pb-14 sm:pt-16 lg:pt-20">
                <div class="mx-auto max-w-6xl">
                    <div class="mb-8 text-center sm:mb-10">
                        <h2 class="text-xl font-bold tracking-tight text-[#1F2937] sm:text-2xl">Timeline &amp; Alur Seleksi</h2>
                        <p class="mx-auto mt-2 max-w-xl text-xs leading-relaxed text-slate-500 sm:text-sm">
                            Perhatikan baik-baik tiap tanggal penting agar proses pendaftaran Anda berjalan lancar tanpa kendala.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3 sm:gap-4">
                        <article class="rounded-xl border border-[#FEA515] bg-white p-4 shadow-sm sm:p-5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-[#FEA515] text-xs font-bold text-[#1F2937]">01</span>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-[#EE9401]">{{ $pengaturan->jadwalOprecLabel() }}</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Pendaftaran &amp; Berkas</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                {{ $pengaturan->keteranganOprec() }}
                            </p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] font-medium text-[#EE9401]">Tahap Awal Wajib</p>
                        </article>

                        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-[#004ADA]">02</span>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-[#004ADA]">{{ $pengaturan->jadwalWawancaraLabel() }}</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Sesi Wawancara</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                {{ $pengaturan->keteranganWawancara() }}
                            </p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] font-medium text-slate-500">Wawancara Daring / Luring</p>
                        </article>

                        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600">03</span>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-emerald-600">{{ $pengaturan->jadwalPengumumanLabel() }}</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Pengumuman Kelulusan</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                {{ $pengaturan->keteranganPengumuman() }}
                            </p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] font-medium text-emerald-600">Pengumuman Kelulusan</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="requirements" class="relative z-10 px-4 pb-16 pt-6 sm:px-6 sm:pb-20 sm:pt-10 lg:pb-24">
                <div class="mx-auto max-w-6xl">
                    <div class="mb-6 text-center sm:mb-8">
                        <h2 class="text-xl font-bold tracking-tight text-[#1F2937] sm:text-2xl">Persyaratan Calon Anggota</h2>
                        <p class="mt-2 text-xs text-slate-500 sm:text-sm">Pilih tab divisi di bawah untuk melihat persyaratan tiap divisi</p>
                    </div>

                    @if ($divisis->isNotEmpty())
                        <div role="tablist" aria-label="Divisi persyaratan" class="mb-4 flex gap-1.5 overflow-x-auto rounded-xl bg-[#E5EAF2] p-1.5 sm:justify-between sm:gap-1">
                            @foreach ($divisis as $index => $divisi)
                                <button type="button"
                                    role="tab"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    data-divisi-tab="{{ $index }}"
                                    class="shrink-0 cursor-pointer rounded-lg px-3 py-2 text-[10px] transition-colors sm:px-4 sm:text-xs {{ $index === 0 ? 'bg-[#0C5EFF] font-semibold text-white shadow-sm' : 'font-medium text-slate-600 hover:bg-white/60 hover:text-[#1F2937]' }}">
                                    {{ $divisi->name }}
                                </button>
                            @endforeach
                        </div>

                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7 lg:p-8">
                            @foreach ($divisis as $index => $divisi)
                                @php
                                    $persyaratan = $persyaratans->get($divisi->name);
                                    $summary = $persyaratan?->summary ?: ($divisi->description ?: 'Persyaratan calon anggota untuk divisi ' . $divisi->name . '.');
                                    $details = collect(preg_split('/\r\n|\r|\n/', (string) ($persyaratan?->details ?? '')))
                                        ->map(fn ($line) => trim($line))
                                        ->filter()
                                        ->values();
                                @endphp
                                <div data-divisi-panel="{{ $index }}" class="{{ $index === 0 ? '' : 'hidden' }}">
                                    <div class="border-b border-slate-100 pb-4">
                                        <h3 class="text-base font-bold text-[#1F2937] sm:text-lg">{{ $divisi->name }}</h3>
                                        <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                                            {{ $summary }}
                                        </p>
                                    </div>

                                    @if ($details->isNotEmpty())
                                        <ul class="space-y-3 py-5 text-xs leading-relaxed text-[#52627A] sm:text-sm">
                                            @foreach ($details as $item)
                                                <li class="flex items-start gap-2.5 {{ $loop->last ? 'font-semibold text-[#334155]' : '' }}">
                                                    <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                                        <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                                        </svg>
                                                    </span>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="py-5 text-xs text-slate-400 sm:text-sm">
                                            Belum ada rincian persyaratan yang dipublikasikan untuk divisi ini.
                                        </p>
                                    @endif
                                </div>
                            @endforeach

                            <div class="flex flex-col items-start justify-between gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-center">
                                <p class="text-[10px] text-slate-400">
                                    @if ($activeGuidebook)
                                        Unduh Guidebook ({{ $activeGuidebook->title }}) untuk melihat informasi lebih lengkapnya.
                                    @else
                                        Guidebook belum tersedia saat ini.
                                    @endif
                                </p>
                                @if ($activeGuidebook)
                                    <a href="{{ route('guidebook.download') }}"
                                        class="inline-flex items-center gap-2 rounded-lg bg-[#0C5EFF] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#004ADA]">
                                        Unduh Guidebook
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 3v12m0 0 4-4m-4 4-4-4m-3 6v2h14v-2" />
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" disabled
                                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-lg bg-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-500">
                                        Guidebook Belum Tersedia
                                    </button>
                                @endif
                            </div>
                        </article>
                    @else
                        <article class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-xs text-slate-500 shadow-sm sm:p-8 sm:text-sm">
                            Belum ada divisi aktif yang ditampilkan saat ini.
                        </article>
                    @endif
                </div>
            </section>
        </div>
    </main>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('[data-divisi-tab]');
            const panels = document.querySelectorAll('[data-divisi-panel]');

            if (!tabs.length || !panels.length) return;

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.getAttribute('data-divisi-tab');

                    tabs.forEach((btn) => {
                        const isActive = btn.getAttribute('data-divisi-tab') === target;
                        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        btn.classList.toggle('bg-[#0C5EFF]', isActive);
                        btn.classList.toggle('font-semibold', isActive);
                        btn.classList.toggle('text-white', isActive);
                        btn.classList.toggle('shadow-sm', isActive);
                        btn.classList.toggle('font-medium', !isActive);
                        btn.classList.toggle('text-slate-600', !isActive);
                        btn.classList.toggle('hover:bg-white/60', !isActive);
                        btn.classList.toggle('hover:text-[#1F2937]', !isActive);
                    });

                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.getAttribute('data-divisi-panel') !== target);
                    });
                });
            });
        });
    </script>
</body>

</html>