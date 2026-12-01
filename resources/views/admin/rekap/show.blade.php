@extends('layouts.admin')

@section('judul', $pengajuan->user->name)
@section('subjudul', $pengajuan->tanggal_mulai->translatedFormat('d F Y').' - '.$pengajuan->tanggal_selesai->translatedFormat('d F Y'))

@section('konten')
<div class="saring">
    <a href="{{ route('admin.rekap.index') }}"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="kartu">
    <h3>Ringkasan</h3>
    <p>{{ $pengajuan->user->profil?->universitas }}. Pembimbing: {{ $pengajuan->nama_pembimbing }}.</p>

    <div class="aksi">
        @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $status)
            <span class="status {{ $status }}">{{ ucfirst($status) }}: {{ $rekap->where('status', $status)->count() }}</span>
        @endforeach
    </div>

    <dl class="rincian">
        <dt>Hari kerja</dt>
        <dd>{{ $rekap->count() }}</dd>
        <dt>Logbook diisi</dt>
        <dd>{{ $logbook->count() }}</dd>
        <dt>Disetujui</dt>
        <dd>{{ $logbook->where('status', 'disetujui')->count() }}</dd>
        <dt>Lupa absen pulang</dt>
        <dd>{{ $tanpaPulang }}</dd>
    </dl>
</div>

<div class="kartu">
    <h3>Pola Tanda</h3>
    <p>{{ $jumlahDitandai }} dari {{ $jumlahAbsenGps }} hari absen ditandai sistem.</p>

    @if ($pola->isNotEmpty())
        <ul class="daftar">
            @foreach ($pola as $tanda => $jumlah)
                <li>{{ $tanda }}: <strong>{{ $jumlah }} kali</strong></li>
            @endforeach
        </ul>
    @endif

    @if ($alasan->isNotEmpty())
        <p class="kecil">Alasan yang dipilih:</p>
        <ul class="daftar">
            @foreach ($alasan as $teks => $jumlah)
                <li>{{ $teks }}: <strong>{{ $jumlah }} kali</strong></li>
            @endforeach
        </ul>
    @endif
</div>

<div class="kartu">
    <h3>Rincian Harian</h3>
    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Logbook</th>
                    <th>Tanda</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rekap as $baris)
                    <tr>
                        <td>{{ $baris['tanggal']->format('d/m/Y') }}</td>
                        <td><span class="status {{ $baris['status'] }}">{{ ucfirst($baris['status']) }}</span></td>
                        <td>{{ substr($baris['absen']?->jam_masuk ?? '-', 0, 5) }}</td>
                        <td>{{ substr($baris['absen']?->jam_pulang ?? '-', 0, 5) }}</td>
                        <td>{{ ucfirst($logbook->get($baris['tanggal']->toDateString())?->status ?? '-') }}</td>
                        <td>
                            @foreach ($baris['absen']?->daftarTanda() ?? [] as $tanda)
                                <div class="tanda">{{ $tanda }}</div>
                            @endforeach

                            @if ($baris['absen']?->tinjauan)
                                <small>{{ ucfirst($baris['absen']->tinjauan) }} admin</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection