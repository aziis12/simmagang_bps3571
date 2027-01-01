<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->string('aspek')->nullable();
        });

        $daftar = [
            'Evaluasi Mentor (Pembimbing Magang)' => [
                'Kejelasan mentor dalam menyampaikan arahan dan penjelasan mengenai tugas yang diberikan.',
                'Kecepatan dan kualitas respons mentor terhadap kendala, draf, atau pertanyaan teknis selama magang.',
                'Kesesuaian porsi tugas yang diberikan dengan kemampuan dan bidang selama kegiatan magang.',
                'Kesantunan, objektivitas, dan profesionalisme mentor dalam membina peserta magang.',
                'Ketersediaan instruksi kerja, template, atau contoh acuan sebelum mengerjakan tugas.',
            ],
            'Penyelenggaraan & Tata Kelola Magang (Satker)' => [
                'Kejelasan orientasi awal, pembagian unit/tim kerja, dan kesesuaian penempatan dengan kompetensi peserta.',
                'Kewajaran tenggat serta ruang waktu jam kerja dan istirahat tanpa tuntutan ketersediaan terus-menerus.',
                'Kesempatan yang diberikan kepada peserta magang untuk berinteraksi dan bekerja sama dengan pegawai.',
                'Penerapan etika dan profesionalitas pegawai dalam lingkungan kerja.',
                'Kemudahan prosedur perizinan apabila terdapat halangan atau kendala.',
                'Penerapan kedisiplinan dan ketepatan waktu di lingkungan kerja BPS Kota Kediri.',
                'Kesempatan untuk terlibat dalam kegiatan kantor, rapat, pelayanan, atau kegiatan lainnya di BPS Kota Kediri.',
            ],
            'Sarana & Prasarana Satuan Kerja' => [
                'Ketersediaan meja, kursi, penerangan, dan kenyamanan ruang kerja bagi peserta magang.',
                'Kenyamanan fasilitas umum (toilet, musala, area istirahat).',
                'Kebersihan, keamanan, dan ketertiban lingkungan kantor BPS Kota Kediri.',
                'Kenyamanan ruang kerja selama pelaksanaan magang.',
                'Ketersediaan kanal komunikasi resmi (grup koordinasi, PIC, atau SOP singkat) yang mudah diakses.',
            ],
            'Layanan Pegawai & Budaya Kerja' => [
                'Sikap menerima dan kesediaan staf/operator membantu peserta magang saat berkoordinasi.',
                'Ketanggapan bagian umum/kepegawaian/PIC magang dalam menindaklanjuti kebutuhan peserta.',
                'Budaya kerja yang diterapkan di lingkungan BPS Kota Kediri dalam mendukung kegiatan magang.',
            ],
            'Teknologi, Sistem & Infrastruktur Digital' => [
                'Ketersediaan peralatan IT yang mendukung tugas, termasuk jaringan internet.',
                'Kecepatan penanganan saat terjadi kendala teknis, sinkronisasi, atau error sistem.',
            ],
            'Manfaat dan Pengembangan Kompetensi' => [
                'Kegiatan magang memberikan penguatan kemampuan peserta dalam berkoordinasi, berkomunikasi efektif, dan berkolaborasi dalam tim.',
                'Kegiatan magang memberikan pembekalan kompetensi teknis dan kesiapan mental peserta untuk memasuki dunia kerja profesional.',
                'Kegiatan magang meningkatkan ketepatan waktu, konsistensi, serta tanggung jawab peserta dalam penyelesaian tugas.',
            ],
            'Pertanyaan Terbuka & Integritas' => [
                'Hal apa yang paling berkesan dan bagian mana yang paling perlu diperbaiki pada bimbingan mentor maupun tata kelola BPS Kota Kediri?',
                'Apakah mentor/pegawai di satuan kerja pernah meminta atau menerima suap, imbalan, dan/atau gratifikasi di luar ketentuan resmi?',
            ],
        ];

        foreach ($daftar as $aspek => $soal) {
            foreach ($soal as $urut => $teks) {
                $jenis = 'skala';

                if ($aspek === 'Pertanyaan Terbuka & Integritas') {
                    $jenis = $urut === 0 ? 'uraian' : 'ya_tidak';
                }

                DB::table('pertanyaan')->insert([
                    'aspek' => $aspek,
                    'jenis' => $jenis,
                    'teks' => $teks,
                    'aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('pertanyaan')->whereNotNull('aspek')->delete();

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropColumn('aspek');
        });
    }
};