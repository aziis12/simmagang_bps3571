@if (session('sukses'))
    <div class="pesan sukses">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('sukses') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="pesan gagal">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
@endif