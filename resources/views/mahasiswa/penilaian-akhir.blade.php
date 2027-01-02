@extends('layouts.mahasiswa')

@section('judul', 'Penilaian akhir')
@section('subjudul', 'Hasil penilaian akhir magangmu')

@section('konten')
<div class="max-w-3xl">
    @include('partials.nilai.mahasiswa')
</div>
@endsection
