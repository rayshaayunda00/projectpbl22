<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = [
            [
                'slug' => 'kopiah-rajutan',
                'title' => 'Eksklusivitas Kopiah Rajutan Handmade',
                'image' => 'kopiah1.jpeg',
                'image2' => 'kopiah2.jpeg',
                'excerpt' => 'Kopiah rajutan hadir sebagai perpaduan tradisi dan gaya modern...',
                'content' => $this->kopiahContent(),
            ],
            [
                'slug' => 'tumbler-rajutan',
                'title' => 'Tempat Tumbler Rajutan: Cantik dan Fungsional',
                'image' => 'tumbler1.jpeg',
                'image2' => 'tumbler2.jpeg',
                'excerpt' => 'Cover tumbler rajutan kini jadi lifestyle baru...',
                'content' => $this->tumblerContent(),
            ],
            [
                'slug' => 'tas-rajutan',
                'title' => 'Tas Rajutan Handmade: Fashion yang Berkarakter',
                'image' => 'tas1.jpeg',
                'image2' => 'tas2.jpeg',
                'excerpt' => 'Tas rajutan berkembang menjadi tren fashion modern...',
                'content' => $this->tasContent(),
            ],
        ];

        return view('blog.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blogs = [
            [
                'slug' => 'kopiah-rajutan',
                'title' => 'Eksklusivitas Kopiah Rajutan Handmade',
                'image' => 'kopiah1.jpeg',
                'image2' => 'kopiah2.jpeg',
                'excerpt' => 'Kopiah rajutan hadir sebagai perpaduan tradisi dan gaya modern...',
                'content' => $this->kopiahContent(),
            ],
            [
                'slug' => 'tumbler-rajutan',
                'title' => 'Tempat Tumbler Rajutan: Cantik dan Fungsional',
                'image' => 'tumbler1.jpeg',
                'image2' => 'tumbler2.jpeg',
                'excerpt' => 'Cover tumbler rajutan kini jadi lifestyle baru...',
                'content' => $this->tumblerContent(),
            ],
            [
                'slug' => 'tas-rajutan',
                'title' => 'Tas Rajutan Handmade: Fashion yang Berkarakter',
                'image' => 'tas1.jpeg',
                'image2' => 'tas2.jpeg',
                'excerpt' => 'Tas rajutan berkembang menjadi tren fashion modern...',
                'content' => $this->tasContent(),
            ],
        ];

        $blog = collect($blogs)->firstWhere('slug', $slug);

        abort_if(!$blog, 404);

        return view('blog.show', compact('blog'));
    }

    private function kopiahContent()
    {
        return "
Kopiah rajutan adalah salah satu produk handmade yang semakin populer di kalangan anak muda hingga orang dewasa. Dengan desain yang fleksibel, nyaman, dan penuh karakter, kopiah rajutan menghadirkan sentuhan tradisional yang dikemas secara modern.

Material yang digunakan biasanya benang premium yang lembut, tidak panas, dan nyaman digunakan berjam-jam. Selain itu, kopiah rajutan juga dapat disesuaikan dengan ukuran kepala dan motif pilihan.

Sebagai pelengkap ibadah atau gaya kasual sehari-hari, kopiah rajutan mampu memberikan kesan unik tanpa meninggalkan nilai budaya.
        ";
    }

    private function tumblerContent()
    {
        return "
Tempat tumbler rajutan bukan hanya sekadar pelindung botol minum, tapi juga aksesoris gaya hidup masa kini. Banyak orang menggunakannya untuk tampil beda saat ke kantor, sekolah, gym, hingga travelling.

Keunggulannya terletak pada kekuatan rajutan, warna yang bisa dikustom, dan tali panjang yang praktis dibawa ke mana saja. Dengan desain yang mendukung berbagai ukuran tumbler, produk ini menjadi favorit pecinta sustainable living.
        ";
    }

    private function tasContent()
    {
        return "
Tas rajutan kini menjadi simbol karya seni sekaligus fashion statement. Modelnya beragam, mulai dari sling bag, tote bag, hingga handbag untuk acara santai maupun formal.

Setiap tas rajutan memiliki karakter yang khas karena dibuat secara handmade, bukan produksi massal. Benang, pola, dan warna bisa disesuaikan sesuai selera pengguna, sehingga menghasilkan tas unik yang tidak pasaran.

Produk ini juga sering dijadikan hadiah, souvenir, dan koleksi pribadi.
        ";
    }
}
