@php($ikon = $ikon ?? 'mortarboard')

<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
    {{-- Lingkaran transparan --}}
    <div class="absolute -top-32 -right-32 size-[28rem] rounded-full bg-biru/10"></div>
    <div class="absolute top-1/3 -right-20 size-64 rounded-full bg-biru/5"></div>
    <div class="absolute -bottom-40 left-1/3 size-[30rem] rounded-full bg-biru/10"></div>

    {{-- Pola titik --}}
    <div class="ornamen-titik absolute top-24 right-10 h-40 w-56"></div>
    <div class="ornamen-titik absolute bottom-24 left-1/2 h-32 w-48 max-md:hidden"></div>

    {{-- Siluet ikon besar --}}
    <i class="bi bi-{{ $ikon }} absolute right-6 bottom-4 -rotate-12 text-[14rem] leading-none text-biru/10 max-md:text-[9rem]"></i>
</div>