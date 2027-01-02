<a href="{{ route('pembimbing.penilaian', ['periode' => $pengajuan->periode_magang_id]) }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-semibold text-biru">
    <i class="bi bi-arrow-left"></i> Kembali ke penilaian
</a>

<div class="mb-4 flex items-center gap-3 rounded-2xl border border-garis bg-white p-4">
    <x-avatar :user="$pengajuan->user" />
    <div class="min-w-0">
        <strong class="block truncate">{{ $pengajuan->user->name }}</strong>
        <small class="block truncate text-abu">{{ $pengajuan->user->profil?->universitas }}</small>
    </div>
</div>

<div class="mb-3 flex flex-wrap gap-2">
    <x-saring :href="route(request()->route()->getName(), [$pengajuan, 'bulan' => $bulan->format('Y-m'), 'lihat' => 'logbook'])" :aktif="$lihat === 'logbook'">Logbook</x-saring>
    <x-saring :href="route(request()->route()->getName(), [$pengajuan, 'bulan' => $bulan->format('Y-m'), 'lihat' => 'presensi'])" :aktif="$lihat === 'presensi'">Presensi</x-saring>
</div>

<div class="mb-3 flex flex-wrap gap-2">
    @foreach ($pilihan as $teks)
        <x-saring :href="route(request()->route()->getName(), [$pengajuan, 'bulan' => $teks, 'lihat' => $lihat])" :aktif="$bulan->format('Y-m') === $teks">
            {{ \Carbon\Carbon::createFromFormat('!Y-m', $teks)->locale('id')->translatedFormat('M Y') }}
        </x-saring>
    @endforeach
</div>
