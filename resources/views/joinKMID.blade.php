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

            <header
                class="absolute inset-x-0 top-0 z-50 h-14 border-b border-slate-200/70 bg-white/90 px-4 shadow-sm backdrop-blur-md sm:h-16 sm:px-8 lg:h-[6vw] lg:px-16">
                <div class="mx-auto flex h-full max-w-7xl items-center justify-between gap-6">
                    <a href="{{ route('home') }}" aria-label="KMID Home" class="shrink-0">
                        <img src="{{ asset('images/desainKMID/Hi-fi-design/Frame 1686560881.svg') }}"
                            alt="KMID" class="h-8 w-auto sm:h-9 lg:h-11">
                    </a>

                    <nav aria-label="Navigasi utama" class="hidden items-center gap-6 text-xs md:flex lg:gap-10 lg:text-sm">
                        <a href="{{ route('home') }}" class="font-medium text-[#1F1F1F] transition-colors hover:text-[#004ADA]">Home</a>
                        <a href="{{ route('about') }}" class="font-medium text-[#1F1F1F] transition-colors hover:text-[#004ADA]">About</a>
                        <a href="{{ route('activities') }}" class="font-medium text-[#1F1F1F] transition-colors hover:text-[#004ADA]">Activities</a>
                        <a href="{{ route('impact') }}" class="font-medium text-[#1F1F1F] transition-colors hover:text-[#004ADA]">Impact</a>
                        <a href="{{ route('information') }}" class="font-medium text-[#1F1F1F] transition-colors hover:text-[#004ADA]">Information</a>
                    </nav>

                    <details class="relative ml-auto md:hidden">
                        <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-lg text-[#004ADA]"
                            aria-label="Buka menu navigasi">
                            <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </summary>
                        <nav aria-label="Navigasi seluler"
                            class="absolute right-0 top-full mt-2 grid min-w-48 gap-3 rounded-xl border border-slate-100 bg-white p-4 text-sm shadow-xl">
                            <a href="{{ route('home') }}" class="text-[#1F1F1F]">Home</a>
                            <a href="{{ route('about') }}" class="text-[#1F1F1F]">About</a>
                            <a href="{{ route('activities') }}" class="text-[#1F1F1F]">Activities</a>
                            <a href="{{ route('impact') }}" class="text-[#1F1F1F]">Impact</a>
                            <a href="{{ route('information') }}" class="text-[#1F1F1F]">Information</a>
                        </nav>
                    </details>

                    <div class="hidden shrink-0 items-center gap-3 sm:flex">
                        <button type="button" aria-label="Notifikasi"
                            class="flex size-9 items-center justify-center rounded-full text-[#004ADA] transition-colors hover:bg-blue-50">
                            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-5-5.9V4a1 1 0 0 0-2 0v1.1A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
                            </svg>
                        </button>
                        <details class="group relative">
                            <summary aria-label="Buka menu akun Tariq Hifzhillah"
                                class="flex cursor-pointer list-none items-center gap-2 rounded-lg py-1 text-left outline-none transition-colors hover:bg-slate-50 focus-visible:ring-2 focus-visible:ring-[#0C5EFF] focus-visible:ring-offset-2">
                                <span class="flex size-8 items-center justify-center rounded-full bg-[#0C5EFF] text-xs font-bold text-white">T</span>
                                <span class="hidden leading-tight lg:block">
                                    <span class="block text-xs font-semibold text-[#1F1F1F]">Tariq Hifzhillah</span>
                                    <span class="block text-[10px] text-slate-400">Akun Mahasiswa</span>
                                </span>
                                <svg class="hidden size-3 text-slate-500 transition-transform group-open:rotate-180 lg:block"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                                </svg>
                            </summary>
                            <div class="absolute right-0 top-full z-[60] mt-2 w-[min(400px,calc(100vw-2rem))] rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#0C5EFF]">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="m5 12 4 4L19 6" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-slate-800">Selamat, kamu lolos seleksi berkas!</p>
                                        <p class="mt-1 text-[10px] leading-relaxed text-slate-500">
                                            Lanjutkan ke tahap wawancara dan pilih jadwal wawancara melalui menu Pengisian Jadwal Wawancara.
                                        </p>
                                        <a href="{{ route('open-recruitment') }}?tab=wawancara"
                                            class="mt-2 inline-flex rounded-md bg-[#004ADA] px-2.5 py-1 text-[10px] font-semibold text-white transition-colors hover:bg-[#003FBA]">
                                            Isi Jadwal Wawancara
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </header>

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
                        <p class="text-xl font-bold text-[#004ADA] sm:text-2xl lg:text-3xl">9</p>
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
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-[#EE9401]">1–15 Maret 2025</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Pendaftaran &amp; Berkas</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Pengisian formulir identitas diri, pengunggahan CV kreatif, serta dokumen portofolio karya awal melalui tautan resmi.
                            </p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] font-medium text-[#EE9401]">Tahap Awal Wajib</p>
                        </article>

                        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-[#004ADA]">02</span>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-[#004ADA]">16–24 Maret 2025</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Sesi Wawancara</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Diskusi mendalam bersama BPH seputar motivasi, komitmen waktu, serta peninjauan teknis hasil pengerjaan case study.
                            </p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] font-medium text-slate-500">Wawancara Daring / Luring</p>
                        </article>

                        <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-emerald-50 text-xs font-bold text-emerald-600">03</span>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-emerald-600">5 April 2025</p>
                            <h3 class="mt-1 text-sm font-bold text-[#1F2937] sm:text-base">Pengumuman Kelulusan</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Pengumuman resmi status baru KMID 2025 dilanjutkan dengan First Gathering &amp; Onboarding ekosistem kerja inovatif.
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

                    <div aria-label="Divisi persyaratan" class="mb-4 flex gap-1.5 overflow-x-auto rounded-xl bg-[#E5EAF2] p-1.5 sm:justify-between sm:gap-1">
                        <span class="shrink-0 rounded-lg bg-[#0C5EFF] px-3 py-2 text-[10px] font-semibold text-white shadow-sm sm:px-4 sm:text-xs">Media Creative</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">Humas &amp; Publikasi</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">Perlombaan</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">IPDP</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">ITDP</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">Poster Digital</span>
                        <span class="shrink-0 rounded-lg px-3 py-2 text-[10px] font-medium text-slate-600 sm:px-3 sm:text-xs">MicroTeaching Digital</span>
                    </div>

                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7 lg:p-8">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-base font-bold text-[#1F2937] sm:text-lg">Media Creative</h3>
                            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                                Menciptakan pengalaman desain yang intuitif, estetis, dan informatif.
                            </p>
                        </div>

                        <ul class="space-y-3 py-5 text-xs leading-relaxed text-[#52627A] sm:text-sm">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                Mahasiswa aktif Universitas Gadjah Mada jenjang D4 maupun S1 minimal semester 2 hingga semester 6.
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                Menguasai tools desain terutama Figma.
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                Memahami metodologi Design Thinking, serta perancangan informasi pada desain.
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                Mampu bekerja sama antar tim maupun antar divisi.
                            </li>
                            <li class="flex items-start gap-2.5 font-semibold text-[#334155]">
                                <span class="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-md bg-blue-50 text-[#3C7EFF]">
                                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                Wajib melampirkan portofolio (Behance, Dribbble, Google Drive, atau Figma file link).
                            </li>
                        </ul>

                        <div class="flex flex-col items-start justify-between gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-center">
                            <p class="text-[10px] text-slate-400">Unduh Guidebook untuk melihat informasi lebih lengkapnya.</p>
                            <button type="button"
                                class="inline-flex items-center gap-2 rounded-lg bg-[#0C5EFF] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#004ADA]">
                                Unduh Guidebook
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 3v12m0 0 4-4m-4 4-4-4m-3 6v2h14v-2" />
                                </svg>
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </main>

    @include('layouts.footer')
</body>

</html>