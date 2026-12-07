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
        'hero_gambar' => ['Banner Landing Page', 'Foto lebar di bagian atas halaman depan. Disarankan 16:9, minimal 1600 px.'],
        'tentang_gambar' => ['Foto Bagian Tentang', 'Foto kantor atau kegiatan. Disarankan 4:3.'],
        'login_gambar' => ['Gambar Halaman Masuk dan Daftar', 'Ilustrasi sisi kanan halaman masuk. Disarankan tegak (sekitar 4:5).'],
        'banner_mahasiswa' => ['Banner Beranda Mahasiswa', 'Banner di bagian atas beranda mahasiswa. Disarankan lebar (3:1 atau 16:9).'],
        'logo' => ['Logo SIMMAGANG', 'Logo kecil (persegi), PNG transparan lebih bagus.'],
        'logo_bps' => ['Logo BPS', 'Logo BPS di pojok kiri atas halaman masuk.'],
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

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        static::$cache = null;
    }
}