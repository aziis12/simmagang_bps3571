<a href="{{ route('notifikasi') }}" aria-label="Notifikasi" class="relative grid size-10 flex-none place-items-center rounded-full border border-garis bg-white text-lg text-biru">
    <i class="bi bi-bell"></i>
    @include('partials.angka', ['kunci' => 'notif', 'posisi' => 'absolute -top-1 -right-1'])
</a>