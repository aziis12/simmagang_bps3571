<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ArsipMahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_archive_tabs_only_show_completed_students(): void
    {
        $admin = $this->buatUser('Admin Arsip', 'admin');
        $periodeId = DB::table('periode_magang')->insertGetId([
            'nama' => 'Periode Uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $selesai = $this->buatPengajuan('Mahasiswa Selesai', $periodeId, today()->subDay());
        $this->buatPengajuan('Mahasiswa Aktif', $periodeId, today()->addDays(10));

        $this->actingAs($admin)
            ->get(route('admin.absensi', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Mahasiswa Selesai')
            ->assertDontSee('Mahasiswa Aktif');

        $this->get(route('admin.logbook', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Mahasiswa Selesai')
            ->assertDontSee('Mahasiswa Aktif');

        $this->get(route('admin.penilaian', ['arsip' => 1, 'periode' => $periodeId]))
            ->assertOk()
            ->assertSee('Mahasiswa Selesai')
            ->assertDontSee('Mahasiswa Aktif');

        $this->get(route('admin.penilaian-akhir', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Mahasiswa Selesai')
            ->assertDontSee('Mahasiswa Aktif');

        $this->get(route('admin.sertifikat', ['lihat' => 'selesai']))
            ->assertOk()
            ->assertSee('Mahasiswa Selesai')
            ->assertDontSee('Mahasiswa Aktif')
            ->assertDontSee(route('admin.sertifikat.simpan', $selesai), false);
    }

    public function test_supervisor_can_open_completed_students_read_only_archive(): void
    {
        $pembimbing = $this->buatUser('Pembimbing Arsip', 'pembimbing');
        $pegawaiId = DB::table('pegawai')->insertGetId([
            'nama' => 'Pembimbing Arsip',
            'aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $periodeId = DB::table('periode_magang')->insertGetId([
            'nama' => 'Periode Bimbingan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $selesai = $this->buatPengajuan('Anak Didik Selesai', $periodeId, today()->subDay(), $pegawaiId);
        $this->buatPengajuan('Anak Didik Aktif', $periodeId, today()->addDays(10), $pegawaiId);

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->actingAs($pembimbing)
            ->get(route('pembimbing.peserta.daftar', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Anak Didik Selesai')
            ->assertDontSee('Anak Didik Aktif');

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->get(route('pembimbing.peserta', [$selesai, 'lihat' => 'presensi']))
            ->assertOk()
            ->assertSee('Presensi');

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->get(route('pembimbing.penilaian', ['arsip' => 1, 'periode' => $periodeId]))
            ->assertOk()
            ->assertSee('Anak Didik Selesai')
            ->assertDontSee('Anak Didik Aktif')
            ->assertDontSee('contenteditable="true"', false);

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->get(route('pembimbing.nilai-akhir', ['arsip' => 1]))
            ->assertOk()
            ->assertSee('Anak Didik Selesai')
            ->assertDontSee('Anak Didik Aktif')
            ->assertSee(route('pembimbing.nilai-akhir.peserta', $selesai), false);

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->put(route('pembimbing.nilai', $selesai), ['bulan' => today()->subMonth()->format('Y-m')])
            ->assertForbidden();

        $this->withSession(['pembimbing_id' => $pegawaiId])
            ->post(route('pembimbing.hasil', $selesai))
            ->assertForbidden();
    }

    private function buatUser(string $nama, string $role)
    {
        $id = DB::table('users')->insertGetId([
            'name' => $nama,
            'email' => str_replace(' ', '.', strtolower($nama)).'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return \App\Models\User::findOrFail($id);
    }

    private function buatPengajuan(string $nama, int $periodeId, $tanggalSelesai, ?int $pembimbingId = null): int
    {
        $mahasiswa = $this->buatUser($nama, 'mahasiswa');

        return DB::table('pengajuan')->insertGetId([
            'user_id' => $mahasiswa->id,
            'periode_magang_id' => $periodeId,
            'tanggal_mulai' => today()->subDays(60)->toDateString(),
            'tanggal_selesai' => $tanggalSelesai->toDateString(),
            'file_surat' => 'surat.pdf',
            'file_cv' => 'cv.pdf',
            'status' => 'diterima',
            'pembimbing_id' => $pembimbingId,
            'nama_pembimbing' => $pembimbingId ? 'Pembimbing Arsip' : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
