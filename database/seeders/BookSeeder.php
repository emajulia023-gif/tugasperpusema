<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori
        $fiksi      = Category::firstOrCreate(['name' => 'Fiksi'],      ['description' => 'Novel dan cerita fiksi']);
        $romance    = Category::firstOrCreate(['name' => 'Romance'],    ['description' => 'Cerita cinta dan romansa']);
        $thriller   = Category::firstOrCreate(['name' => 'Thriller'],   ['description' => 'Cerita menegangkan']);
        $fantasi    = Category::firstOrCreate(['name' => 'Fantasi'],    ['description' => 'Dunia fantasi dan petualangan']);
        $anak       = Category::firstOrCreate(['name' => 'Anak-anak'],  ['description' => 'Buku untuk anak-anak']);
        $sastra     = Category::firstOrCreate(['name' => 'Sastra'],     ['description' => 'Karya sastra Indonesia dan dunia']);
        $komik      = Category::firstOrCreate(['name' => 'Komik'],      ['description' => 'Komik dan novel grafis']);

        $books = [
            [
                'title'          => 'Bumi',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2014,
                'stock'          => 5,
                'status'         => 'available',
                'summary'        => 'Petualangan Raib, seorang gadis yang bisa menghilang, bersama teman-temannya menjelajahi dunia paralel.',
                'cover'          => null,
                'cover_asset'    => 'bumitreliye.jpg',
                'category_id'    => $fiksi->id,
            ],
            [
                'title'          => 'Bulan',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2015,
                'stock'          => 4,
                'status'         => 'available',
                'summary'        => 'Kelanjutan petualangan Raib di dunia paralel yang penuh misteri dan bahaya.',
                'cover_asset'    => 'bulantreliye.jpg',
                'category_id'    => $fiksi->id,
            ],
            [
                'title'          => 'Bintang',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2017,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Raib dan kawan-kawan menghadapi ancaman terbesar di seluruh dunia paralel.',
                'cover_asset'    => 'bntngtrliye.jpg',
                'category_id'    => $fiksi->id,
            ],
            [
                'title'          => 'Matahari',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2016,
                'stock'          => 4,
                'status'         => 'available',
                'summary'        => 'Petualangan seru di dunia paralel dengan musuh yang semakin kuat.',
                'cover_asset'    => 'mtharitreiye.jpg',
                'category_id'    => $fiksi->id,
            ],
            [
                'title'          => 'Lovers by the Sea',
                'author'         => 'Orizuka',
                'publisher'      => 'Haru',
                'published_year' => 2020,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Kisah cinta yang indah di tepi pantai antara dua jiwa yang saling menemukan.',
                'cover_asset'    => 'loversbythesea.jpg',
                'category_id'    => $romance->id,
            ],
            [
                'title'          => 'Together Once More',
                'author'         => 'Orizuka',
                'publisher'      => 'Haru',
                'published_year' => 2021,
                'stock'          => 2,
                'status'         => 'available',
                'summary'        => 'Dua orang yang pernah berpisah dipertemukan kembali oleh takdir.',
                'cover_asset'    => 'together oncemore.jpg',
                'category_id'    => $romance->id,
            ],
            [
                'title'          => 'The Secret Garden',
                'author'         => 'Frances Hodgson Burnett',
                'publisher'      => 'Gramedia',
                'published_year' => 1911,
                'stock'          => 5,
                'status'         => 'available',
                'summary'        => 'Kisah klasik tentang seorang gadis yang menemukan taman rahasia dan mengubah hidupnya.',
                'cover_asset'    => 'thesecretgarden.jpg',
                'category_id'    => $sastra->id,
            ],
            [
                'title'          => 'Little Big',
                'author'         => 'John Crowley',
                'publisher'      => 'Gramedia',
                'published_year' => 1981,
                'stock'          => 2,
                'status'         => 'available',
                'summary'        => 'Kisah keluarga Drinkwater dan perjalanan mereka ke dunia yang lebih besar dari yang terlihat.',
                'cover_asset'    => 'littlebig.jpg',
                'category_id'    => $fantasi->id,
            ],
            [
                'title'          => 'Fireborn',
                'author'         => 'Aisling Fowler',
                'publisher'      => 'HarperCollins',
                'published_year' => 2021,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Petualangan seorang gadis muda yang harus menguasai kekuatan api untuk menyelamatkan dunianya.',
                'cover_asset'    => 'fireborn.jpg',
                'category_id'    => $fantasi->id,
            ],
            [
                'title'          => 'Dog Man',
                'author'         => 'Dav Pilkey',
                'publisher'      => 'Scholastic',
                'published_year' => 2016,
                'stock'          => 6,
                'status'         => 'available',
                'summary'        => 'Komik seru tentang pahlawan setengah anjing setengah manusia yang melawan kejahatan.',
                'cover_asset'    => 'dogman.jpg',
                'category_id'    => $komik->id,
            ],
            [
                'title'          => 'Ghostly',
                'author'         => 'Audrey Niffenegger',
                'publisher'      => 'Scribner',
                'published_year' => 2015,
                'stock'          => 2,
                'status'         => 'available',
                'summary'        => 'Kumpulan cerita hantu yang menakutkan dan memikat dari berbagai penulis terkenal.',
                'cover_asset'    => 'ghostly.jpg',
                'category_id'    => $thriller->id,
            ],
            [
                'title'          => 'The Rooster Bar',
                'author'         => 'John Grisham',
                'publisher'      => 'Doubleday',
                'published_year' => 2017,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Tiga mahasiswa hukum yang terlilit utang memutuskan untuk melawan sistem yang menindas mereka.',
                'cover_asset'    => 'roosterbar.jpg',
                'category_id'    => $thriller->id,
            ],
            [
                'title'          => 'Theo Tan and the Fox Spirit',
                'author'         => 'Jesse Q. Sutanto',
                'publisher'      => 'Scholastic',
                'published_year' => 2022,
                'stock'          => 4,
                'status'         => 'available',
                'summary'        => 'Petualangan Theo Tan bersama roh rubah dalam dunia yang penuh misteri dan sihir.',
                'cover_asset'    => 'theo tan fox.jpg',
                'category_id'    => $anak->id,
            ],
            [
                'title'          => 'Lila',
                'author'         => 'Marilynne Robinson',
                'publisher'      => 'Farrar Straus',
                'published_year' => 2014,
                'stock'          => 2,
                'status'         => 'available',
                'summary'        => 'Kisah seorang wanita tunawisma yang menemukan cinta dan tempat berlabuh di kota kecil Iowa.',
                'cover_asset'    => 'lila.jpg',
                'category_id'    => $sastra->id,
            ],
            [
                'title'          => 'Pemimpin',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2019,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Kisah inspiratif tentang kepemimpinan sejati dan pengorbanan.',
                'cover_asset'    => 'pemin.jpg',
                'category_id'    => $sastra->id,
            ],
            [
                'title'          => 'Keteguhan',
                'author'         => 'Tere Liye',
                'publisher'      => 'Gramedia',
                'published_year' => 2020,
                'stock'          => 3,
                'status'         => 'available',
                'summary'        => 'Kisah tentang keteguhan hati dalam menghadapi cobaan hidup.',
                'cover_asset'    => 'keteg.jpg',
                'category_id'    => $sastra->id,
            ],
        ];

        foreach ($books as $bookData) {
            $assetFile = $bookData['cover_asset'];
            unset($bookData['cover_asset']);

            // Simpan path ke public/assets (tidak perlu storage)
            $bookData['cover'] = 'assets/' . $assetFile;

            Book::firstOrCreate(
                ['title' => $bookData['title'], 'author' => $bookData['author']],
                $bookData
            );
        }
    }
}
