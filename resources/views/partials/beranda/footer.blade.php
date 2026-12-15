<footer class="bg-biru-tua px-6 py-8 text-center md:py-12 text-white">
    <p class="heading-6 tracking-widest">SIMMAGANG</p>
    <p class="body-6 mt-2">Sistem Informasi Manajemen Magang BPS Kota Kediri</p>
    <div class="body-5 mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2">
        @foreach ($menu as $id => $nama)
            <a href="#{{ $id }}" class="hover:underline">{{ $nama }}</a>
        @endforeach
    </div>
    <div class="body-6 mt-6 flex flex-wrap justify-center gap-6">
        <a href="{{ route('privasi') }}" class="hover:underline">Kebijakan privasi</a>
        <a href="{{ route('syarat') }}" class="hover:underline">Syarat penggunaan</a>
    </div>
    <p class="body-6 mt-6">&copy; {{ date('Y') }} BPS Kota Kediri</p>
</footer>