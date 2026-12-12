<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BukuController extends Controller
{
    private const FOLDER_COVER = 'buku/cover';

    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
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

    public function buku(): View
    {
        return $this->index();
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
