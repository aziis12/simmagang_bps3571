@extends('layouts.admin')

@section('judul', 'Detail Pengajuan')
@section('subjudul', $pengajuan->user->name)

@section('konten')
<div class="kartu">
    <span class="status {{ $pengajuan->labelStatus() }}">{{ ucfirst($pengajuan->labelStatus()) }}</span>

    <dl class="rincian">
        <dt>NIM</dt>
        <dd>{{ $pengajuan->user->profil?->nim }}</dd>
        <dt>Universitas</dt>
        <dd>{{ $pengajuan->user->profil?->universitas }}</dd>
        <dt>Jurusan</dt>
        <dd>{{ $pengajuan->user->profil?->jurusan }}</dd>
        <dt>Semester</dt>
        <dd>{{ $pengajuan->user->profil?->semester ?? '-' }}</dd>
        <dt>Nomor HP</dt>
        <dd>{{ $pengajuan->user->profil?->no_hp }}</dd>
        <dt>Email</dt>
        <dd>{{ $pengajuan->user->email }}</dd>
        <dt>Periode</dt>
        <dd>{{ $pengajuan->tanggal_mulai->translatedFormat('d F Y') }} - {{ $pengajuan->tanggal_selesai->translatedFormat('d F Y') }}</dd>
        <dt>Bidang</dt>
        <dd>{{ $pengajuan->unit?->nama ?? 'Tidak memilih' }}</dd>
    </dl>

    <div class="aksi">
        <a href="{{ route('admin.pengajuan.berkas', [$pengajuan, 'surat']) }}" target="_blank" class="tombol garis">Lihat Surat</a>
        <a href="{{ route('admin.pengajuan.berkas', [$pengajuan, 'cv']) }}" target="_blank" class="tombol garis">Lihat CV</a>

        @if ($pengajuan->file_loa)
            <a href="{{ route('admin.pengajuan.loa', $pengajuan) }}" target="_blank" class="tombol garis">Lihat LOA</a>
        @endif
    </div>
</div>

<div class="kartu">
    <h3>Peserta pada Tanggal Ini</h3>
    <p>Paling banyak <strong>{{ $terbanyak }} peserta lain</strong> magang di hari yang sama.</p>

    @if ($kuota)
        <p>Kuota {{ $kuota }}, sisa tempat: <strong>{{ max($kuota - $terbanyak, 0) }}</strong></p>
    @else
        <p>Kuota belum diatur.</p>
    @endif

    @if ($pesertaLain->isNotEmpty())
        <ul class="daftar">
            @foreach ($pesertaLain as $peserta)
                <li>{{ $peserta->user->name }} ({{ $peserta->tanggal_mulai->format('d/m/Y') }} - {{ $peserta->tanggal_selesai->format('d/m/Y') }})</li>
            @endforeach
        </ul>
    @endif
</div>

<div class="kartu">
    <h3>Keputusan</h3>

    @if (in_array($pengajuan->status, ['diproses', 'diterima']))
        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Nama Pembimbing (wajib jika diterima)
                <input type="text" name="nama_pembimbing" value="{{ old('nama_pembimbing', $pengajuan->nama_pembimbing) }}">
            </label>
            <label>Surat LOA (PDF, maksimal 2 MB){{ $pengajuan->file_loa ? '. Kosongkan jika tidak diganti' : ' - wajib jika diterima' }}
                <input type="file" name="file_loa" accept=".pdf">
            </label>
            <label>Catatan (wajib jika revisi atau ditolak)
                <textarea name="catatan_admin" rows="3">{{ old('catatan_admin', $pengajuan->status === 'diterima' ? $pengajuan->catatan_admin : '') }}</textarea>
            </label>

            <div class="aksi">
                @if ($pengajuan->status === 'diterima')
                    <button type="submit" name="status" value="diterima" class="tombol">Simpan Perubahan</button>
                @else
                    <button type="submit" name="status" value="diterima" class="tombol">Terima</button>
                    <button type="submit" name="status" value="revisi" class="tombol kuning">Minta Revisi</button>
                    <button type="submit" name="status" value="ditolak" class="tombol merah">Tolak</button>
                @endif
            </div>
        </form>
    @else
        <p>{{ $pengajuan->status === 'revisi' ? 'Menunggu perbaikan dari mahasiswa.' : 'Pengajuan ini sudah ditolak.' }}</p>
        <div class="catatan"><strong>Catatan:</strong> {{ $pengajuan->catatan_admin }}</div>
    @endif
</div>
@endsection