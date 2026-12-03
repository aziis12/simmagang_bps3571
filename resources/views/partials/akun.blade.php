@php($item = 'flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2.5 font-semibold text-teks hover:bg-biru-muda hover:text-biru')

<div class="relative flex-none">
    <input type="checkbox" id="buka-akun" class="peer" hidden>
    <label for="buka-akun" class="grid size-11 cursor-pointer place-items-center rounded-full bg-biru font-bold text-white">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </label>
    <label for="buka-akun" class="fixed inset-0 z-30 hidden peer-checked:block"></label>

    <div class="absolute top-14 right-0 z-40 hidden w-60 rounded-2xl border border-garis bg-white p-2 shadow-xl peer-checked:block">
        <div class="mb-1.5 border-b border-garis px-3 py-2.5">
            <strong class="block truncate">{{ auth()->user()->name }}</strong>
            <small class="block truncate text-abu">{{ auth()->user()->email }}</small>
        </div>

        @if (auth()->user()->role === 'mahasiswa')
            <a href="{{ route('mahasiswa.profil') }}" class="{{ $item }}"><i class="bi bi-person"></i> Profil dan Password</a>
        @else
            <a href="{{ route('password') }}" class="{{ $item }}"><i class="bi bi-key"></i> Ganti Password</a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="{{ $item }}"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </div>
</div>