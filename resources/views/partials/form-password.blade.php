@php($dua = $dua ?? false)

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')
    <x-input label="Password Lama" type="password" name="password_lama" required />

    <div @class(['grid gap-x-4 md:grid-cols-2' => $dua])>
        <x-input label="Password Baru (minimal 8 karakter)" type="password" name="password" minlength="8" required />
        <x-input label="Ulangi Password Baru" type="password" name="password_confirmation" minlength="8" required />
    </div>

    <x-tombol>Ganti Password</x-tombol>
</form>