<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::create([
            'judul' => '5 Cara Mengatasi Kecemasan (Anxiety)',
            'isi' => 'Kecemasan adalah hal yang wajar, namun jika berlebihan dapat mengganggu aktivitas sehari-hari. Beberapa cara mengatasinya antara lain dengan latihan pernapasan, olahraga ringan, menjaga pola tidur, dan berbicara dengan orang terpercaya.',
            'tanggal_publikasi' => now(),
            'penulis' => 'Dr. Neo (Psikolog)',
            'gambar' => 'anxiety.jpg'
        ]);

        Article::create([
            'judul' => 'Pentingnya Tidur untuk Kesehatan Mental',
            'isi' => 'Kurang tidur dapat mempengaruhi mood, konsentrasi, dan produktivitas. Tidur yang cukup membantu otak memproses emosi dan menjaga keseimbangan mental.',
            'tanggal_publikasi' => now(),
            'penulis' => 'Admin MentalHealth',
            'gambar' => 'sleep.jpg'
        ]);
    }
}
