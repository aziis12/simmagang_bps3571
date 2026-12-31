<?php

namespace App\Http\Controllers;

use App\Mail\PesanEmail;
use App\Models\Notifikasi;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

use function Illuminate\Support\defer;

class ChatController extends Controller
{
    /** Jumlah pesan yang belum dibaca. */
    public function belum(Request $request, User $mahasiswa)
    {
        $this->cekAkses($request, $mahasiswa);

        return ['belum' => $this->belumDibaca($request, $mahasiswa)->count()];
    }

    public function pesan(Request $request, User $mahasiswa)
    {
        $this->cekAkses($request, $mahasiswa);

        // Baru dianggap sudah dibaca kalau kolom chat diklik (?baca=1).
        if ($request->boolean('baca')) {
            $this->belumDibaca($request, $mahasiswa)->update(['dibaca_pada' => now()]);
        }

        $idBelum = $this->belumDibaca($request, $mahasiswa)->pluck('id');

        return Pesan::where('mahasiswa_id', $mahasiswa->id)
            ->orderBy('id')
            ->get()
            ->map(fn ($pesan) => [
                'isi' => $pesan->isi,
                'jam' => $pesan->created_at->format('d/m H:i'),
                'saya' => (int) $pesan->pengirim_id === $request->user()->id,
                'baru' => $idBelum->contains($pesan->id),
            ]);
    }

    public function kirim(Request $request, User $mahasiswa)
    {
        $this->cekAkses($request, $mahasiswa);

        $data = $request->validate(['isi' => 'required|string|max:1000']);

        // Lonceng notifikasi hanya untuk pesan pertama yang belum dibaca, supaya tidak menumpuk.
        $sudahAda = Pesan::where('mahasiswa_id', $mahasiswa->id)
            ->where('pengirim_id', $request->user()->id)
            ->whereNull('dibaca_pada')
            ->exists();

        Pesan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'pengirim_id' => $request->user()->id,
            'isi' => $data['isi'],
        ]);

        if (! $sudahAda) {
            $this->beriTahu($request->user(), $mahasiswa);
        }

        // Email dikirim untuk setiap pesan.
        $this->kirimEmail($request->user(), $mahasiswa, $data['isi']);

        return ['ok' => true];
    }

    /** Pesan dari lawan bicara yang belum dibaca. */
    private function belumDibaca(Request $request, User $mahasiswa)
    {
        $query = Pesan::where('mahasiswa_id', $mahasiswa->id)->whereNull('dibaca_pada');

        return $request->user()->role === 'admin'
            ? $query->where('pengirim_id', $mahasiswa->id)
            : $query->where('pengirim_id', '!=', $mahasiswa->id);
    }

    private function beriTahu(User $pengirim, User $mahasiswa): void
    {
        if ($pengirim->role === 'admin') {
            Notifikasi::kirim($mahasiswa, 'Pesan baru dari admin', 'Buka chat di halaman Pengajuan.',
                route('mahasiswa.pengajuan.index', [], false));

            return;
        }

        $pengajuan = $mahasiswa->pengajuan()->latest('id')->first();

        if ($pengajuan) {
            Notifikasi::kirimKeAdmin('Pesan chat baru', $mahasiswa->name.' mengirim pesan.',
                route('admin.pengajuan.show', $pengajuan, false));
        }
    }

    private function kirimEmail(User $pengirim, User $mahasiswa, string $isi): void
    {
        if ($pengirim->role === 'admin') {
            $penerima = collect([$mahasiswa]);
            $dari = 'Admin BPS';
            $link = route('mahasiswa.pengajuan.index').'#chat';
        } else {
            $penerima = User::where('role', 'admin')->get();
            $dari = $pengirim->name;
            $pengajuan = $mahasiswa->pengajuan()->latest('id')->first();
            $link = ($pengajuan
                ? route('admin.pengajuan.show', $pengajuan)
                : route('admin.pengajuan.index')).'#chat';
        }

        // defer: email dikirim setelah pesan tersimpan, supaya chat tidak menunggu.
        defer(function () use ($penerima, $dari, $isi, $link) {
            foreach ($penerima as $orang) {
                try {
                    Mail::to($orang->email)->send(new PesanEmail($orang->name, $dari, $isi, $link));
                } catch (Throwable $e) {
                    report($e);
                }
            }
        });
    }

    private function cekAkses(Request $request, User $mahasiswa): void
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $user = $request->user();

        abort_unless($user->role === 'admin' || $user->id === $mahasiswa->id, 403);
    }
}