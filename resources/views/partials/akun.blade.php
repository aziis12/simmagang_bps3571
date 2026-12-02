<div class="akun">
    <input type="checkbox" id="buka-akun" hidden>
    <label for="buka-akun" class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</label>
    <label for="buka-akun" class="lapis"></label>

    <div class="menu-akun">
        <div class="identitas">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->email }}</small>
        </div>

        @if (auth()->user()->role === 'mahasiswa')
            <a href="{{ route('mahasiswa.profil') }}"><i class="bi bi-person"></i> Profil dan Password</a>
        @else
            <a href="{{ route('password') }}"><i class="bi bi-key"></i> Ganti Password</a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-left"></i> Keluar</button>
        </form>
    </div>
</div>