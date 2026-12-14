<?php

namespace Database\Seeders;

use App\Models\Hewan;
use Illuminate\Database\Seeder;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'slug' => 'ikan-badut',
                'urutan' => 1,
                'nama' => 'Ikan Badut',
                'nama_latin' => 'Amphiprion ocellaris',
                'tagline' => 'Aku ikan badut, bukan badut beneran ya!',
                'gambar' => 'ikan-badut.png',
                'ciri_fisik' => 'Tubuh oranye cerah dengan tiga garis putih berbingkai hitam. Panjangnya sekitar 8–11 cm.',
                'habitat' => 'Perairan hangat terumbu karang. Berlindung di antara tentakel anemon laut.',
                'makanan' => 'Alga, plankton kecil, dan sisa makanan di sekitar anemon.',
                'peran' => 'Membersihkan anemon dari parasit, dan kotorannya jadi pupuk bagi anemon.',
                'fakta' => 'Semua ikan badut lahir sebagai jantan. Kalau betina pemimpin kelompok mati, jantan terbesar berubah jadi betina!',
            ],
            [
                'slug' => 'ikan-kakatua',
                'urutan' => 2,
                'nama' => 'Ikan Kakatua',
                'nama_latin' => 'Famili Scaridae',
                'tagline' => 'Gigiku nyatu kayak paruh, gemes kan?',
                'gambar' => 'ikan-kakatua.png',
                'ciri_fisik' => 'Gigi menyatu seperti paruh burung kakatua. Sisiknya berwarna biru, hijau, dan merah muda.',
                'habitat' => 'Terumbu karang tropis perairan dangkal di Indo-Pasifik dan Karibia.',
                'makanan' => 'Alga yang tumbuh di karang, dikerik dengan paruhnya yang kuat.',
                'peran' => 'Menjaga karang dari alga berlebih. Kotorannya jadi pasir putih halus di pantai.',
                'fakta' => 'Beberapa ikan kakatua bikin "kantong tidur" dari lendir saat malam hari buat melindungi diri dari pemangsa.',
            ],
            [
                'slug' => 'ikan-kupu-kupu',
                'urutan' => 3,
                'nama' => 'Ikan Kupu-Kupu',
                'nama_latin' => 'Famili Chaetodontidae',
                'tagline' => 'Setia banget, kami couple goals!',
                'gambar' => 'ikan-kupu-kupu.png',
                'ciri_fisik' => 'Tubuh pipih dan bulat, berwarna kuning cerah. Ada bintik seperti mata dekat ekor.',
                'habitat' => 'Terumbu karang tropis perairan dangkal. Sering terlihat berenang berpasangan.',
                'makanan' => 'Polip karang, cacing kecil, dan plankton.',
                'peran' => 'Penanda kesehatan terumbu karang. Jumlahnya menurun saat karang rusak.',
                'fakta' => 'Bintik mirip mata di dekat ekornya mengelabui pemangsa supaya salah menyerang bagian tubuh yang tidak berbahaya.',
            ],
            [
                'slug' => 'penyu-hijau',
                'urutan' => 4,
                'nama' => 'Penyu Hijau',
                'nama_latin' => 'Chelonia mydas',
                'tagline' => 'Slow living is my lifestyle~',
                'gambar' => 'penyu-hijau.png',
                'ciri_fisik' => 'Tempurung halus berwarna cokelat zaitun dan sirip depan besar seperti dayung.',
                'habitat' => 'Laut tropis, padang lamun, dan terumbu karang. Bertelur di pantai berpasir.',
                'makanan' => 'Dewasa memakan lamun dan alga. Anak penyu juga memakan hewan kecil.',
                'peran' => 'Merumput lamun supaya padang lamun tetap sehat dan subur.',
                'fakta' => 'Penyu betina balik ke pantai tempat ia menetas untuk bertelur. Disebut "hijau" karena warna lemaknya, bukan tempurungnya.',
            ],
            [
                'slug' => 'bintang-laut',
                'urutan' => 5,
                'nama' => 'Bintang Laut',
                'nama_latin' => 'Kelas Asteroidea',
                'tagline' => 'Lengan putus? Santai, tumbuh lagi kok!',
                'gambar' => 'bintang-laut.png',
                'ciri_fisik' => 'Tubuh berbentuk bintang dengan lima lengan atau lebih. Ribuan kaki tabung kecil ada di bawah lengannya.',
                'habitat' => 'Dasar laut, celah batu, dan karang dangkal hingga laut dalam.',
                'makanan' => 'Kerang, siput, dan hewan kecil. Beberapa jenis juga memakan alga dan bangkai.',
                'peran' => 'Menjaga jumlah kerang dan siput tetap seimbang, serta ikut membersihkan dasar laut.',
                'fakta' => 'Bintang laut nggak punya otak maupun darah, dan bisa menumbuhkan kembali lengannya yang putus!',
            ],
            [
                'slug' => 'gurita',
                'urutan' => 6,
                'nama' => 'Gurita',
                'nama_latin' => 'Ordo Octopoda',
                'tagline' => '3 jantung, 8 tangan, anti gabut!',
                'gambar' => 'gurita.png',
                'ciri_fisik' => 'Delapan lengan dengan pengisap dan tubuh lunak tanpa tulang. Punya tiga jantung dan darah biru.',
                'habitat' => 'Celah batu dan gua kecil di terumbu karang yang dijadikan sarang.',
                'makanan' => 'Kepiting, udang, dan kerang kecil.',
                'peran' => 'Mengendalikan jumlah kepiting dan udang, sekaligus jadi makanan hewan laut yang lebih besar.',
                'fakta' => 'Gurita bisa mengubah warna dan tekstur kulitnya dalam sekejap untuk bersembunyi, dan cerdas banget!',
            ],
            [
                'slug' => 'kuda-laut',
                'urutan' => 7,
                'nama' => 'Kuda Laut',
                'nama_latin' => 'Genus Hippocampus',
                'tagline' => 'Di sini yang hamil bapaknya, lho!',
                'gambar' => 'kuda-laut.png',
                'ciri_fisik' => 'Kepala mirip kuda, ekor melingkar yang bisa memegang, dan tubuh berlapis lempeng tulang. Berenang tegak.',
                'habitat' => 'Padang lamun, hutan bakau, dan terumbu karang dangkal.',
                'makanan' => 'Udang kecil dan plankton yang dihisap lewat moncongnya yang panjang.',
                'peran' => 'Pemangsa plankton kecil. Kehadirannya menandakan lamun dan terumbu masih sehat.',
                'fakta' => 'Pada kuda laut, justru sang ayah yang mengandung telur dan melahirkan anak-anaknya!',
            ],
            [
                'slug' => 'anemon-laut',
                'urutan' => 8,
                'nama' => 'Anemon Laut',
                'nama_latin' => 'Ordo Actiniaria',
                'tagline' => 'Rumahku open house buat ikan badut!',
                'gambar' => 'anemon-laut.png',
                'ciri_fisik' => 'Tubuh seperti tabung dengan banyak tentakel berwarna-warni yang memiliki sel penyengat.',
                'habitat' => 'Menempel pada karang atau batu di terumbu karang dangkal.',
                'makanan' => 'Plankton, ikan kecil, dan udang. Juga dapat energi dari alga yang hidup di tubuhnya.',
                'peran' => 'Jadi rumah dan tempat berlindung bagi ikan badut dan udang kecil.',
                'fakta' => 'Ikan badut kebal sengatan anemon karena tubuhnya dilapisi lendir pelindung khusus.',
            ],
            [
                'slug' => 'kerang-raksasa',
                'urutan' => 9,
                'nama' => 'Kerang Raksasa',
                'nama_latin' => 'Tridacna gigas',
                'tagline' => 'Gede-gede gini aku ramah, kok!',
                'gambar' => 'kerang-raksasa.png',
                'ciri_fisik' => 'Cangkang besar bergelombang dengan tepi mantel berwarna-warni. Panjangnya bisa lebih dari 1 meter.',
                'habitat' => 'Menempel di dasar terumbu karang dangkal di perairan Indo-Pasifik.',
                'makanan' => 'Menyaring plankton dari air dan dapat energi dari alga di dalam mantelnya.',
                'peran' => 'Menyaring air laut agar jernih. Cangkangnya jadi tempat berlindung hewan kecil.',
                'fakta' => 'Kerang raksasa bisa hidup lebih dari 100 tahun dan merupakan kerang terbesar di dunia!',
            ],
        ];

        // firstOrCreate: kalau dijalankan lagi, editan dari Postman tidak tertimpa
        foreach ($data as $hewan) {
            Hewan::firstOrCreate(['slug' => $hewan['slug']], $hewan);
        }
    }
}
