<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['judul', 'harga', 'deskripsi', 'genre_id', 'gambar_cover'])]
class Buku extends Model
{
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }


    public function hasCover(): bool
    {
        return filled($this->gambar_cover)
            && Storage::disk('public')->exists($this->gambar_cover);
    }

    public function coverUrl(): ?string
    {
        return $this->hasCover() ? asset('storage/'.$this->gambar_cover) : null;
    }
}
