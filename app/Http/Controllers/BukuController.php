<?php

namespace App\Http\Controllers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    private const FOLDER_COVER = 'buku/cover';

    private const PER_HALAMAN = 9;

    private const HARGA_MAKSIMUM = 2147483647;

    public function index(Request $request): View|RedirectResponse
    {
        $validator = Validator::make(
            $request->query(),
            $this->rulesFilter($request),
            $this->pesanValidasiFilter(),
            $this->atributFilter(),
        );

        $filter = collect($validator->valid())
            ->filter(fn ($nilai) => filled($nilai))
            ->all();

        $query = Buku::with('genre')
            ->when($filter['q'] ?? null, function (Builder $query, string $kataKunci) {
                $pola = '%'.$this->escapeLike($kataKunci).'%';

                $query->where(function (Builder $query) use ($pola) {
                    $query->whereRaw("bukus.judul like ? escape '!'", [$pola])
                        ->orWhereRaw("bukus.deskripsi like ? escape '!'", [$pola]);
                });
            })
            ->when($filter['genre_id'] ?? null, fn (Builder $query, $genreId) => $query->where('bukus.genre_id', (int) $genreId))
            ->when(isset($filter['harga_min']), fn (Builder $query) => $query->where('bukus.harga', '>=', (int) $filter['harga_min']))
            ->when(isset($filter['harga_max']), fn (Builder $query) => $query->where('bukus.harga', '<=', (int) $filter['harga_max']))
            ->latest()
            ->orderByDesc('id');

        $bukuList = $query->paginate(self::PER_HALAMAN)->appends($filter);

        if ($bukuList->isEmpty() && $bukuList->currentPage() > 1) {
            return redirect()->to($bukuList->url($bukuList->lastPage()));
        }

        return view('buku.index', [
            'bukuList' => $bukuList,
            'genres' => Genre::orderBy('name')->get(['id', 'name']),
            'input' => $this->nilaiInput($request),
            'filterAktif' => $filter !== [],
        ])->withErrors($validator);
    }

    public function create(): View
    {
        return view('buku.create', [
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->rules(coverWajib: true),
            $this->pesanValidasi(),
        );

        $pathCover = $request->file('gambar_cover')->store(self::FOLDER_COVER, 'public');
        $data['gambar_cover'] = $pathCover;

        try {
            Buku::create($data);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($pathCover);
            throw $e;
        }

        return redirect('/buku')->with('pesan-sukses', 'Buku berhasil ditambahkan');
    }

    public function edit(string $id): View
    {
        return view('buku.edit', [
            'id' => $id,
            'buku' => Buku::findOrFail($id),
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate(
            $this->rules(coverWajib: false),
            $this->pesanValidasi(),
        );

        unset($data['gambar_cover']);

        $coverLama = $buku->gambar_cover;
        $coverBaru = null;

        if ($request->hasFile('gambar_cover')) {
            $coverBaru = $request->file('gambar_cover')->store(self::FOLDER_COVER, 'public');
            $data['gambar_cover'] = $coverBaru;
        }

        try {
            $buku->update($data);
        } catch (Throwable $e) {
            if ($coverBaru) {
                Storage::disk('public')->delete($coverBaru);
            }
            throw $e;
        }

        if ($coverBaru && filled($coverLama)) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect('/buku')->with('pesan-sukses', 'Buku berhasil diubah');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $coverLama = $buku->gambar_cover;

        $buku->delete();

        if (filled($coverLama)) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect('/buku')->with('pesan-sukses', 'Buku berhasil dihapus');
    }

    public function downloadCover(string $id): StreamedResponse
    {
        $buku = Buku::findOrFail($id);
        $disk = Storage::disk('public');

        abort_if(blank($buku->gambar_cover) || ! $disk->exists($buku->gambar_cover), 404);

        $ekstensi = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);
        $namaFile = 'cover-'.(Str::slug($buku->judul) ?: 'buku').($ekstensi ? '.'.$ekstensi : '');

        return $disk->download($buku->gambar_cover, $namaFile);
    }

    public function buku(Request $request): View|RedirectResponse
    {
        return $this->index($request);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rulesFilter(Request $request): array
    {
        $hargaMax = ['nullable', 'integer', 'min:0', 'max:'.self::HARGA_MAKSIMUM];

        // Bandingkan dengan harga_min hanya jika harga_min berisi bilangan bulat.
        if (is_string($min = $request->query('harga_min')) && filter_var($min, FILTER_VALIDATE_INT) !== false) {
            $hargaMax[] = 'gte:harga_min';
        }

        return [
            'q' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['nullable', 'integer', Rule::exists('genres', 'id')],
            'harga_min' => ['nullable', 'integer', 'min:0', 'max:'.self::HARGA_MAKSIMUM],
            'harga_max' => $hargaMax,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanValidasiFilter(): array
    {
        return [
            'q.string' => 'Kata kunci harus berupa teks.',
            'q.max' => 'Kata kunci tidak boleh lebih dari :max karakter.',
            'genre_id.integer' => 'Genre yang dipilih tidak valid.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'harga_min.min' => 'Harga minimum tidak boleh negatif.',
            'harga_min.max' => 'Harga minimum terlalu besar.',
            'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'harga_max.min' => 'Harga maksimum tidak boleh negatif.',
            'harga_max.max' => 'Harga maksimum terlalu besar.',
            'harga_max.gte' => 'Harga maksimum tidak boleh lebih kecil daripada harga minimum.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function atributFilter(): array
    {
        return [
            'q' => 'kata kunci',
            'genre_id' => 'genre',
            'harga_min' => 'harga minimum',
            'harga_max' => 'harga maksimum',
        ];
    }

    /**
     * 
     *
     * @return array<string, string>
     */
    private function nilaiInput(Request $request): array
    {
        $hasil = [];

        foreach (['q', 'genre_id', 'harga_min', 'harga_max'] as $nama) {
            $nilai = $request->query($nama);
            $hasil[$nama] = is_string($nilai) ? $nilai : '';
        }

        return $hasil;
    }

    private function escapeLike(string $nilai): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $nilai);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(bool $coverWajib): array
    {
        return [
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'integer', Rule::exists('genres', 'id')],
            'gambar_cover' => [
                $coverWajib ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048', 
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanValidasi(): array
    {
        return [
            'genre_id.required' => 'Genre wajib dipilih.',
            'genre_id.integer' => 'Genre yang dipilih tidak valid.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.required' => 'Cover buku wajib diunggah.',
            'gambar_cover.file' => 'Cover harus berupa file gambar.',
            'gambar_cover.uploaded' => 'Cover gagal diunggah. Pastikan ukuran file tidak lebih dari 2 MB.',
            'gambar_cover.mimes' => 'Cover harus berformat JPEG, JPG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran cover tidak boleh lebih dari 2 MB.',
        ];
    }
}