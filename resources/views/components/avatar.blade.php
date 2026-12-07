@props(['user', 'ukuran' => 'size-11'])

@if ($user->foto)
    <img src="{{ $user->fotoUrl() }}" alt="{{ $user->name }}" {{ $attributes->class([$ukuran, 'flex-none rounded-full object-cover object-top']) }}>
@else
    <span {{ $attributes->class([$ukuran, 'grid flex-none place-items-center rounded-full bg-biru font-bold text-white']) }}>
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </span>
@endif