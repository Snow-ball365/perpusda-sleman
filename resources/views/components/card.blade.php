<article class="group relative flex h-full min-h-64 flex-col overflow-hidden rounded-2xl border border-sky-100 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    <div class="-mx-6 -mt-6 mb-5 flex h-56 items-center justify-center overflow-hidden border-b border-sky-100 bg-slate-100">
        @if ($buku->hasCover())
            <img src="{{ $buku->coverUrl() }}" alt="Cover buku {{ $buku->judul }}" loading="lazy"
                class="h-full w-full object-contain">
        @else
            <div class="flex flex-col items-center gap-2 text-slate-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.008v.008h-.008V9.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>
                <span class="text-xs font-medium">Belum ada cover</span>
            </div>
        @endif
    </div>

    <div class="flex items-start justify-between gap-4">
        <div class="flex min-w-0 items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700 transition duration-300 group-hover:border-sky-200 group-hover:bg-sky-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h2 class="pt-1 text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-sky-800">
                {{ $buku->judul }}
            </h2>
            <a href="{{ route('buku.edit', $buku->id) }}"
             class="text-sm font-medium text-sky-600 hover:text-sky-500">Edit</a>

            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-medium text-sky-600 hover:text-sky-500">Delete</button>
            </form>
        </div>
        
        <span class="shrink-0 rounded-lg border border-sky-100 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    <div aria-hidden="true" class="my-5 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent"></div>

    <p class="text-lg font-bold text-slate-650">
        {{ $buku->genre->name}}
    </p>
    <p class="text-sm leading-7 text-slate-600">
        {{ $buku->deskripsi }}
    </p>

    @if ($buku->hasCover())
        <a href="{{ route('buku.cover.download', $buku->id) }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-lg border border-sky-200 bg-sky-50 px-4 py-2 text-sm font-medium text-sky-700 transition hover:bg-sky-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Unduh Cover
        </a>
    @endif
</article>
