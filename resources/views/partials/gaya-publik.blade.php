@push('gaya')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<style>
    .skl { font-family: 'Poppins', sans-serif; }
    .skl h1, .skl h2 { text-wrap: balance; }

    .judul { font-size: 1.875rem; line-height: 2.25rem; font-weight: 600; }

    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 8px 16px; border-radius: 9999px; background: #0a6c9f; color: #fff;
        font-size: .875rem; line-height: 1.25rem; font-weight: 600;
        transition: transform .3s, background-color .3s;
    }
    .btn:hover { background: #07486d; transform: translateY(-2px); }

    .melayang { animation: melayang 4s ease-in-out infinite; }
    .melayang-lambat { animation: melayang 6s ease-in-out infinite; }
    @keyframes melayang { 50% { transform: translateY(8px); } }

    @media (prefers-reduced-motion: reduce) {
        .melayang, .melayang-lambat { animation: none; }
        .btn:hover { transform: none; }
    }
</style>
@endpush 