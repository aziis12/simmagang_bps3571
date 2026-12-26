@php($adalahAdmin = auth()->user()->role === 'admin')

<div data-chat="{{ route('chat.pesan', $mahasiswa) }}">
    <button type="button" data-chat-tombol aria-label="Buka chat"
        class="fixed right-4 bottom-[calc(5rem+env(safe-area-inset-bottom))] z-20 grid size-14 cursor-pointer place-items-center rounded-full bg-biru text-2xl text-white shadow-lg hover:bg-biru-tua md:right-6 md:bottom-6">
        <i class="bi bi-chat-dots-fill"></i>
        <span data-chat-angka hidden
            class="absolute -top-1 -right-1 min-w-6 rounded-full border-2 border-white bg-red-600 px-1 text-center text-xs leading-5 font-bold"></span>
    </button>

    <section data-chat-kotak hidden aria-label="Chat"
        class="fixed inset-0 z-[60] bg-white md:inset-auto md:right-6 md:bottom-6 md:h-[32rem] md:max-h-[calc(100dvh-3rem)] md:w-96 md:overflow-hidden md:rounded-2xl md:border md:border-garis md:shadow-2xl">
        <div class="flex h-full flex-col">
            <header class="flex items-center gap-2 bg-biru-tua px-4 pt-[calc(0.75rem+env(safe-area-inset-top))] pb-3 text-white">
                <strong class="min-w-0 flex-1 truncate">{{ $adalahAdmin ? $mahasiswa->name : 'Chat Admin BPS' }}</strong>
                <button type="button" data-chat-tutup aria-label="Tutup chat" class="cursor-pointer text-xl"><i class="bi bi-x-lg"></i></button>
            </header>

            <div data-chat-isi class="min-h-0 flex-1 space-y-2 overflow-y-auto bg-latar p-3"></div>

            <form data-chat-form class="flex gap-2 border-t border-garis p-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))]">
                <input type="text" maxlength="1000" autocomplete="off" placeholder="Tulis pesan..."
                    class="min-w-0 flex-1 rounded-xl border border-garis px-3 py-2">
                <button aria-label="Kirim" class="cursor-pointer rounded-xl bg-biru px-4 text-white"><i class="bi bi-send-fill"></i></button>
            </form>
        </div>
    </section>
</div>