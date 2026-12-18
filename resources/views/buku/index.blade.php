<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Ini adalah buku</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300"></div>
                <a href="{{ route('buku.create') }}" class="mt-6 inline-block rounded-md bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Tambah Buku</a>
            </header>

            {{-- Form pencarian dan filter --}}
            <form method="GET" action="{{ route('buku') }}" novalidate
                class="mb-8 rounded-2xl border border-sky-100 bg-white p-5 shadow-sm shadow-slate-900/5 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-12">
                    <div class="sm:col-span-2 lg:col-span-12">
                        <label for="q" class="mb-1.5 block text-sm font-medium text-slate-700">Kata kunci</label>
                        <input type="search" id="q" name="q" value="{{ $input['q'] }}" maxlength="100"
                            placeholder="Cari judul atau deskripsi buku"
                            @error('q') aria-invalid="true" aria-describedby="q-error" @enderror
                            class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-2 focus:outline-offset-0 focus:outline-sky-600 @error('q') border-red-400 @else border-slate-300 @enderror">
                        @error('q')
                            <p id="q-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-6">
                        <label for="genre_id" class="mb-1.5 block text-sm font-medium text-slate-700">Genre</label>
                        <select id="genre_id" name="genre_id"
                            @error('genre_id') aria-invalid="true" aria-describedby="genre_id-error" @enderror
                            class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 focus:outline-2 focus:outline-offset-0 focus:outline-sky-600 @error('genre_id') border-red-400 @else border-slate-300 @enderror">
                            <option value="">Semua Genre</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" @selected($input['genre_id'] === (string) $genre->id)>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                        @error('genre_id')
                            <p id="genre_id-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-3">
                        <label for="harga_min" class="mb-1.5 block text-sm font-medium text-slate-700">Harga minimum (Rp)</label>
                        <input type="number" id="harga_min" name="harga_min" value="{{ $input['harga_min'] }}"
                            min="0" step="1" inputmode="numeric" placeholder="0"
                            @error('harga_min') aria-invalid="true" aria-describedby="harga_min-error" @enderror
                            class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-2 focus:outline-offset-0 focus:outline-sky-600 @error('harga_min') border-red-400 @else border-slate-300 @enderror">
                        @error('harga_min')
                            <p id="harga_min-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lg:col-span-3">
                        <label for="harga_max" class="mb-1.5 block text-sm font-medium text-slate-700">Harga maksimum (Rp)</label>
                        <input type="number" id="harga_max" name="harga_max" value="{{ $input['harga_max'] }}"
                            min="0" step="1" inputmode="numeric" placeholder="Tanpa batas"
                            @error('harga_max') aria-invalid="true" aria-describedby="harga_max-error" @enderror
                            class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-2 focus:outline-offset-0 focus:outline-sky-600 @error('harga_max') border-red-400 @else border-slate-300 @enderror">
                        @error('harga_max')
                            <p id="harga_max-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        Cari &amp; Terapkan Filter
                    </button>
                    <a href="{{ route('buku') }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-sky-200 bg-sky-50 px-5 py-2 text-sm font-medium text-sky-700 transition hover:bg-sky-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                        Reset
                    </a>
                </div>
            </form>

            <div class="mb-6 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                <h2 class="text-lg font-semibold tracking-tight text-slate-900">Buku Terbaru</h2>
                <a href="{{ route('buku') }}" class="text-sm font-medium text-sky-600 hover:text-sky-500">Lihat Semua</a>
            </div>

            @if ($bukuList->total() > 0)
                <p class="mb-5 text-sm text-slate-600" role="status">
                    Menampilkan {{ $bukuList->firstItem() }}&ndash;{{ $bukuList->lastItem() }} dari {{ $bukuList->total() }} buku
                </p>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach
                </div>

                @if ($bukuList->hasPages())
                    <div class="mt-10">
                        {{ $bukuList->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-dashed border-sky-200 bg-white px-6 py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                        </svg>
                    </div>
                    @if ($filterAktif)
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Tidak ada buku yang cocok</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Coba ubah kata kunci, pilih genre lain, atau longgarkan rentang harga.
                        </p>
                        <a href="{{ route('buku') }}"
                            class="mt-6 inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-sky-700">
                            Hapus semua filter
                        </a>
                    @else
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">Belum ada buku</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-600">
                            Koleksi buku masih kosong. Tambahkan buku pertama untuk mulai mengisi katalog.
                        </p>
                        <a href="{{ route('buku.create') }}"
                            class="mt-6 inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-sky-700">
                            Tambah Buku
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>
</x-layout>