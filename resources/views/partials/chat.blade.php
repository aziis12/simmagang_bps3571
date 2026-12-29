@php($adalahAdmin = auth()->user()->role === 'admin')

<section id="chat" tabindex="-1" data-chat="{{ route('chat.pesan', $mahasiswa, false) }}" aria-label="Chat"
    class="mb-3 flex h-[32rem] scroll-mt-32 flex-col overflow-hidden rounded-2xl border-2 border-biru bg-white shadow-xl focus-within:ring-4 focus-within:ring-biru/25 lg:sticky lg:top-32 lg:mb-0 lg:h-[calc(100dvh-9.5rem)]">
    <header class="flex items-center gap-3 bg-biru px-4 py-3.5 text-white">
        <span class="grid size-11 flex-none place-items-center rounded-full bg-white text-xl text-biru">
            <i class="bi bi-chat-dots-fill"></i>
        </span>
        <div class="min-w-0 flex-1">
            <strong class="block truncate text-lg leading-tight">{{ $adalahAdmin ? $mahasiswa->name : 'Chat Admin BPS' }}</strong>
            <small class="block truncate text-sky-100">{{ $adalahAdmin ? 'Balas pesan peserta di sini' : 'Tanya admin di sini' }}</small>
        </div>
        <span data-chat-angka hidden class="rounded-full bg-red-600 px-2.5 py-0.5 text-sm font-bold whitespace-nowrap ring-2 ring-white"></span>
    </header>

    <div data-chat-isi class="min-h-0 flex-1 space-y-2.5 overflow-y-auto bg-biru-muda p-3"></div>

    <form data-chat-form class="flex gap-2 border-t-2 border-biru bg-white p-3">
        <input type="text" maxlength="1000" autocomplete="off" placeholder="Tulis pesan di sini..."
            class="min-h-12 min-w-0 flex-1 rounded-xl border-2 border-biru px-3 py-2 placeholder:text-abu focus:outline-3 focus:outline-biru/30">
        <button aria-label="Kirim" class="min-w-12 cursor-pointer rounded-xl bg-biru px-4 text-lg text-white hover:bg-biru-tua"><i class="bi bi-send-fill"></i></button>
    </form>
</section>