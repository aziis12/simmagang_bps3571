{{-- Daftar bidang --}}
@if ($bidang->isNotEmpty())
    <section class="px-6 pt-6 md:pt-8">
        <h2 class="body-5 text-center text-abu">{{ $bidang->count() }} bidang di BPS Kota Kediri</h2>
        <ul class="mx-auto mt-4 flex max-w-4xl flex-wrap justify-center gap-x-8 gap-y-3">
            @foreach ($bidang as $item)
                <li class="title-2 text-biru-tua/60">{{ $item->nama }}</li>
            @endforeach
        </ul>
    </section>
@endif

{{-- Layanan --}}
<section id="layanan" class="scroll-mt-24 px-6 pt-12 md:pt-24">
    <div class="mx-auto max-w-xl text-center" data-muncul>
        <h2 class="heading-3">Satu web untuk seluruh masa magang</h2>
        <p class="body-3 mt-4 text-abu">SIMMAGANG mengurus pengajuan, presensi, dan logbook magang di BPS Kota Kediri.</p>
    </div>

    <div class="mx-auto mt-14 grid max-w-6xl gap-12 md:mt-20 md:grid-cols-3 md:gap-6">
        @foreach ($layanan as [$ikon, $warna, $judul, $isi])
            <article class="rounded-2xl bg-white px-6 pb-8 text-center shadow-xl shadow-biru-tua/10" data-muncul>
                <div class="{{ $warna }} mx-auto grid size-16 -translate-y-8 place-items-center rounded-full text-3xl text-white shadow-lg">
                    <i class="ph {{ $ikon }}"></i>
                </div>
                <h3 class="heading-6">{{ $judul }}</h3>
                <p class="body-3 mt-3 text-abu">{{ $isi }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- Cara daftar --}}
<section id="cara" class="scroll-mt-24 px-6 pt-12 md:pt-24">
    <div class="mx-auto max-w-xl text-center" data-muncul>
        <h2 class="heading-3">Tiga langkah sampai mulai magang</h2>
    </div>

    <ol class="mx-auto mt-8 grid max-w-5xl gap-6 md:mt-12 md:gap-8 md:grid-cols-3">
        @foreach ($langkah as [$judul, $isi])
            <li class="text-center" data-muncul>
                <span class="heading-6 mx-auto grid size-12 place-items-center rounded-full border-2 border-biru text-biru">{{ $loop->iteration }}</span>
                <h3 class="heading-6 mt-4">{{ $judul }}</h3>
                <p class="body-3 mt-2 text-abu">{{ $isi }}</p>
            </li>
        @endforeach
    </ol>

    {{-- Jadwal harian, jamnya mengikuti menu Pengaturan admin --}}
    @php
        $jadwal = [
            ['ph-sign-in', 'Presensi masuk', "Paling lambat $batasMasuk"],
            ['ph-sign-out', 'Presensi pulang', 'Dibuka '.$jam($periode?->buka_pulang ?? '16:00')],
            ['ph-notebook', 'Logbook harian', "Dibuka $bukaLogbook"],
        ];
    @endphp
    <div class="mx-auto mt-10 max-w-4xl rounded-3xl bg-biru-tua p-6 md:mt-16 md:p-8 text-center text-white" data-muncul>
        <h3 class="heading-6">Jadwal harian peserta magang</h3>
        <div class="mt-5 grid gap-5 sm:grid-cols-3">
            @foreach ($jadwal as [$ikon, $nama, $waktu])
                <div>
                    <i class="ph {{ $ikon }} text-3xl text-[#8fdcf7]"></i>
                    <p class="body-6 mt-2">{{ $nama }}</p>
                    <p class="title-2">{{ $waktu }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Fitur: status --}}
<section class="mx-auto grid max-w-6xl items-center gap-10 px-6 pt-12 md:gap-16 md:pt-24 md:grid-cols-2">
    <div data-muncul>
        <h2 class="heading-3">Status pengajuan bisa dipantau sendiri</h2>
        <p class="body-3 mt-4 text-abu">Tidak perlu bertanya lewat chat. Buka akunmu untuk melihat apakah pengajuan baru dikirim, sedang diproses, diterima, atau ditolak.</p>
    </div>
    <div class="relative" data-muncul>
        <span class="melayang absolute -top-4 -left-3 size-24 rounded-lg bg-[#29b9e7]"></span>
        <span class="melayang-lambat absolute -right-3 -bottom-4 size-32 rounded-lg bg-biru"></span>
        <ul class="relative space-y-3 rounded-2xl border border-garis bg-white p-4 shadow-xl">
            <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-paper-plane-tilt text-2xl text-biru"></i> Pengajuan terkirim</li>
            <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-hourglass-medium text-2xl text-biru"></i> Sedang diproses admin</li>
            <li class="body-5 flex items-center gap-3 rounded-lg bg-biru-muda p-3"><i class="ph ph-check-circle text-2xl text-green-600"></i> Diterima magang</li>
        </ul>
    </div>
</section>

{{-- Fitur: logbook --}}
<section class="mx-auto grid max-w-6xl items-center gap-10 px-6 pt-12 md:gap-16 md:pt-24 md:grid-cols-2">
    <div class="relative max-md:order-2" data-muncul>
        <span class="absolute -top-8 left-4 size-32 rounded-full bg-[#bfe6f7]"></span>
        <span class="absolute right-8 -bottom-6 size-24 rounded-full bg-biru/30"></span>
        <div class="relative rounded-2xl border border-garis bg-white p-4 shadow-xl">
            <p class="caption-3 text-abu">Contoh logbook</p>
            <p class="body-3 mt-2 rounded-lg bg-biru-muda p-3">Membantu memeriksa kelengkapan isian survei dan merapikan data ke dalam tabel.</p>
            <p class="body-5 mt-3 flex items-center gap-2"><i class="ph ph-seal-check text-xl text-green-600"></i> Disetujui admin</p>
        </div>
    </div>
    <div data-muncul>
        <h2 class="heading-3">Logbook rapi sejak hari pertama</h2>
        <p class="body-3 mt-4 text-abu">Catatan kegiatan tersimpan per tanggal, jadi kamu tidak perlu menyusun ulang dari ingatan saat masa magang selesai.</p>
    </div>
</section>

{{-- Tagline --}}
<section class="mx-auto max-w-[680px] px-6 py-16 text-center md:py-32">
    <p class="heading-3">
        @foreach ($tagline as $baris)
            <span class="block text-balance">
                @foreach (explode(' ', $baris) as $kata)
                    <span class="kata">{{ $kata }}</span>
                @endforeach
            </span>
        @endforeach
    </p>
</section>