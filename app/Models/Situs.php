<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Situs extends Model
{
    protected $table = 'pengaturan_situs';

    protected $guarded = ['id'];

    /** Teks bawaan, dipakai kalau admin belum mengisi. */
    public const BAWAAN = [
        'hero_judul' => 'Bangun Pengalaman Kerjamu Bersama BPS Kota Kediri',
        'hero_deskripsi' => 'Daftar, kirim berkas, dan pantau status pengajuan magangmu dalam satu website. Presensi dan logbook harian juga dikelola di sini.',
        'tentang_judul' => 'Mengenal BPS Kota Kediri',
        'tentang_isi' => 'Badan Pusat Statistik (BPS) Kota Kediri adalah instansi pemerintah yang menyelenggarakan kegiatan statistik di wilayah Kota Kediri. Lewat program magang, mahasiswa berkesempatan belajar langsung tentang pengumpulan, pengolahan, dan penyajian data statistik resmi.',
        'alamat' => 'Jl. Penanggungan No. 14-G, Kota Kediri, Jawa Timur',
        'telepon' => '(0354) 773238',
        'email' => 'bps3571@bps.go.id',
        'website' => 'kedirikota.bps.go.id',
    ];

    /** Slot gambar: kunci => [nama, saran ukuran]. */
    public const GAMBAR = [
        'hero_gambar' => ['Banner Landing Page', 'Foto tegak di bagian atas halaman depan, pengganti gambar HP. Disarankan 4:5, orangnya di tengah.'],
        'tentang_gambar' => ['Foto Tentang BPS', 'Foto kantor atau kegiatan. Disarankan 4:3.'],
        'logo' => ['Logo SIMMAGANG', 'Logo persegi, PNG transparan lebih bagus. Tampil di menu, halaman masuk, dan daftar.'],
        'login_gambar' => ['Gambar Halaman Masuk dan Daftar', 'Gambar di sisi kanan halaman masuk. Disarankan tegak (sekitar 4:5).'],
    ];

    private static ?array $cache = null;

    public static function semua(): array
    {
        return static::$cache ??= static::query()->pluck('nilai', 'kunci')->all();
    }

    public static function ambil(string $kunci): ?string
    {
        $nilai = static::semua()[$kunci] ?? null;

        return filled($nilai) ? $nilai : (static::BAWAAN[$kunci] ?? null);
    }

    public static function gambar(string $kunci): ?string
    {
        $path = static::semua()[$kunci] ?? null;

        return filled($path) ? asset('storage/'.$path) : null;
    }

    /** Path file panduan di disk public, null kalau admin belum mengunggah. */
    public static function panduan(): ?string
    {
        $path = static::semua()['panduan'] ?? null;

        return filled($path) ? $path : null;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        static::$cache = null;
    }
}