<?php

namespace Tests\Unit;

use App\Models\Pengajuan;
use App\Models\Sertifikat;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_kuesioner_can_open_when_certificate_is_uploaded_before_window(): void
    {
        Carbon::setTestNow('2026-12-31');

        $pengajuan = new Pengajuan([
            'tanggal_selesai' => '2027-01-31',
        ]);
        $sertifikat = new Sertifikat([
            'file' => 'sertifikat/peserta.pdf',
        ]);

        $this->assertTrue(Sertifikat::waktunya($pengajuan, $sertifikat));
    }

    public function test_kuesioner_remains_closed_before_window_without_certificate(): void
    {
        Carbon::setTestNow('2026-12-31');

        $pengajuan = new Pengajuan([
            'tanggal_selesai' => '2027-01-31',
        ]);

        $this->assertFalse(Sertifikat::waktunya($pengajuan));
    }
}
