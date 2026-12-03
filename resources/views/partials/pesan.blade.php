@if (session('sukses'))
    <div class="mb-4 flex gap-2.5 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('sukses') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 flex gap-2.5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
@endif