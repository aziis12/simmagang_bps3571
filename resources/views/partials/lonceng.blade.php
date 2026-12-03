<a href="{{ route('notifikasi') }}" class="relative grid size-11 flex-none place-items-center rounded-full border border-garis bg-white text-xl text-biru">
    <i class="bi bi-bell"></i>
    @include('partials.angka', ['kunci' => 'notif', 'posisi' => 'absolute -top-1 -right-1'])
</a>