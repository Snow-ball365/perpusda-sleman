<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        
        $genreManga = Genre::create([
            'name' => 'Manga'
        ]);

        $genreManhwa = Genre::create([
            'name' => 'Manhwa'
        ]);

       
        $mangga = [
            [
                'judul' => 'Arknights Endfield ',
                'harga' => 100000,
                'deskripsi' => 'Arknights Endfield adalah sebuah manga yang diadaptasi dari permainan mobile populer Arknights. Ceritanya mengikuti petualangan para operator dalam menghadapi ancaman dan misteri di dunia dystopian yang penuh dengan konflik dan intrik.',
            ],
            [
                'judul' => 'Naruto',
                'harga' => 80000,
                'deskripsi' => 'Naruto adalah sebuah manga dan anime yang menceritakan kisah seorang ninja muda bernama Naruto Uzumaki yang bercita-cita menjadi Hokage, pemimpin desa Konoha, sambil menghadapi berbagai tantangan dan musuh.',
            ],
        ];

        
        $manhwa = [
            [
                'judul' => 'Solo Leveling',
                'harga' => 120000,
                'deskripsi' => 'Solo Leveling adalah sebuah manhwa yang menceritakan kisah seorang pemburu lemah bernama Sung Jin-Woo yang mendapatkan kemampuan untuk menjadi lebih kuat melalui sistem leveling, menghadapi monster dan tantangan di dunia yang penuh bahaya.',
            ],
            [
                'judul' => 'Tower of God',
                'harga' => 90000,
                'deskripsi' => 'Tower of God adalah sebuah manhwa yang mengikuti perjalanan seorang pemuda bernama Bam saat ia memasuki menara misterius untuk mencari teman lamanya, menghadapi berbagai ujian dan musuh di setiap lantai menara.',
            ],
        ];

       
        foreach ($mangga as $book) {
            Buku::updateOrCreate(
                ['judul' => $book['judul']],
                [
                    'harga' => $book['harga'],
                    'deskripsi' => $book['deskripsi'],
                    'genre_id' => $genreManga->id,
                ]
            );
        }

        
        foreach ($manhwa as $book) {
            Buku::updateOrCreate(
                ['judul' => $book['judul']],
                [
                    'harga' => $book['harga'],
                    'deskripsi' => $book['deskripsi'],
                    'genre_id' => $genreManhwa->id,
                ]
            );
        }
    }
}
