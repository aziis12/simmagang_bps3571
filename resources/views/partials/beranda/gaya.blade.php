@push('gaya')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
<style>
    .skl { font-family: 'Poppins', sans-serif; }
    .skl h1, .skl h2, .skl h3 { text-wrap: balance; }
    .skl p { text-wrap: pretty; }

    .heading-1 { font-size: 2.25rem; line-height: 2.5rem; font-weight: 600; }
    .heading-2 { font-size: 1.875rem; line-height: 2.25rem; font-weight: 600; }
    .heading-3 { font-size: 1.5rem; line-height: 2rem; font-weight: 600; }
    .heading-6 { font-size: 1.25rem; line-height: 1.75rem; font-weight: 600; }
    .title-2 { font-size: 1.125rem; line-height: 1.75rem; font-weight: 500; }
    .body-3 { font-size: 1rem; line-height: 1.5rem; font-weight: 400; }
    .body-5 { font-size: .875rem; line-height: 1.25rem; font-weight: 500; }
    .body-6 { font-size: .875rem; line-height: 1.25rem; font-weight: 400; }
    .caption-3 { font-size: .75rem; line-height: 1rem; font-weight: 600; }
    .button-md { font-size: 1rem; line-height: 1.5rem; font-weight: 600; }
    .button-sm { font-size: .875rem; line-height: 1.25rem; font-weight: 600; }

    @media (min-width: 1024px) {
        .heading-1 { font-size: 3.75rem; line-height: 1; }
        .heading-2 { font-size: 3rem; line-height: 1; }
        .heading-3 { font-size: 2.25rem; line-height: 2.5rem; }
    }

    .judul-hero {
        background: linear-gradient(to right, #000000, #666666);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        padding: 8px 12px; border-radius: 9999px; border: 2px solid transparent; cursor: pointer;
        transition: transform .5s cubic-bezier(.22,1,.36,1), background-color .3s cubic-bezier(.22,1,.36,1);
    }
    .btn-biru { background: #0a6c9f; color: #fff; }
    .btn-biru:hover { background: #07486d; transform: translateY(-2px); }
    .btn-putih { background: #fff; color: #07486d; }
    .btn-putih:hover { background: #e6f4fb; transform: translateY(-2px); }
    .btn-garis { border-color: #0a6c9f; color: #0a6c9f; }
    .btn-garis:hover { background: #e6f4fb; transform: translateY(-2px); }
    .btn:active { transform: scale(.98); }
    .skl a:focus-visible, .skl button:focus-visible, .skl summary:focus-visible { outline: 3px solid #29b9e7; outline-offset: 2px; }

    .melayang { animation: melayang 4s cubic-bezier(.45,0,.55,1) infinite; }
    .melayang-lambat { animation: melayang 6s cubic-bezier(.45,0,.55,1) infinite; }
    @keyframes melayang { 50% { transform: translateY(8px); } }

    .garis-menu { transition: transform .5s cubic-bezier(.22,1,.36,1), opacity .3s cubic-bezier(.22,1,.36,1); }
    .buka .garis-1 { transform: translateY(6px) rotate(45deg); }
    .buka .garis-2 { opacity: 0; }
    .buka .garis-3 { transform: translateY(-6px) rotate(-45deg); }

    #panel { opacity: 0; visibility: hidden; transition: opacity .3s cubic-bezier(.22,1,.36,1), visibility .3s; }
    #panel.buka { opacity: 1; visibility: visible; }
    #panel a { opacity: 0; transform: translateY(24px); transition: opacity .5s cubic-bezier(.22,1,.36,1), transform .5s cubic-bezier(.22,1,.36,1); }
    #panel.buka a { opacity: 1; transform: none; transition-delay: var(--jeda); }

    .menu-atas.aktif { background: #e6f4fb; color: #07486d; }

    .sembunyi { opacity: 0; transform: translateY(32px); }
    .muncul { transition: opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1); }

    .kata { opacity: .3; transition: opacity .5s cubic-bezier(.22,1,.36,1); }
    .kata.nyala { opacity: 1; }

    details summary { list-style: none; }
    details summary::-webkit-details-marker { display: none; }
    details .tanda { transition: transform .5s cubic-bezier(.22,1,.36,1); }
    details[open] .tanda { transform: rotate(45deg); }
    details[open] p { animation: jawab .5s cubic-bezier(.22,1,.36,1); }
    @keyframes jawab { from { opacity: 0; transform: translateY(-8px); } }

    @media (prefers-reduced-motion: reduce) {
        .melayang, .melayang-lambat, details[open] p { animation: none; }
        #panel a { transform: none; }
        .btn:hover, .btn:active { transform: none; }
    }
</style>
@endpush