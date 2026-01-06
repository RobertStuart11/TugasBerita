<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\News;
use Illuminate\Support\Str;

class NewsDataSeeder extends Seeder
{
    public function run()
    {
        // Buat 2 pengguna
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@berita.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $penulis = User::create([
            'name' => 'Penulis Biasa',
            'email' => 'penulis@berita.com',
            'password' => bcrypt('password123'),
            'role' => 'penulis',
        ]);

        // Buat profil untuk admin
        $admin->profile()->create([
            'bio' => 'Admin utama yang mengelola seluruh konten berita.',
            'phone' => '081234567890',
            'photo_url' => 'https://via.placeholder.com/150?text=Admin',
        ]);

        // Buat profil untuk penulis
        $penulis->profile()->create([
            'bio' => 'Penulis teknologi dan gadget.',
            'phone' => '089876543210',
            'photo_url' => 'https://via.placeholder.com/150?text=Penulis',
        ]);

        // Buat 5 kategori
        $categories = [
            'Teknologi',
            'Olahraga',
            'Kesehatan',
            'Politik',
            'Hiburan'
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // Buat 10 tag
        $tags = [
            'AI', 'Gadget', 'Sepak Bola', 'Fitness', 
            'Pemilu', 'Film', 'Kesehatan Mental', 'Startup',
            'Olimpiade', 'Nutrisi'
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => Str::slug($tag),
            ]);
        }

        // Ambil semua data untuk relasi
        $allCategories = Category::all();
        $allTags = Tag::all();
        $allUsers = User::all();

        // Buat 20 berita contoh
        $faker = \Faker\Factory::create('id_ID');

        $judulBerita = [
            'Masa Depan Kecerdasan Buatan',
            'Liga Champions: Final Seru Antara Tim Raksasa',
            '5 Tips Menjaga Kesehatan Mental di Tempat Kerja',
            'Hasil Quick Count Pemilu 2024',
            'Review Film Terbaru yang Wajib Ditonton',
            'Startup Lokal Raih Pendanaan Seri A',
            'Olimpiade 2024: Atlet Indonesia Siap Berlaga',
            'Dampak Teknologi pada Pendidikan Modern',
            'Cara Membangun Otot dengan Latihan di Rumah',
            'Isu Lingkungan Global dan Solusi Lokal',
            'Perkembangan Vaksin Terbaru untuk Penyakit X',
            'Analisis Strategi Timnas di Piala Dunia',
            'Gaya Hidup Sehat untuk Generasi Milenial',
            'Debat Capres 2024: Poin-Poin Penting',
            'Tren Fashion Musim Panas Tahun Ini',
            'Robotika dalam Industri 4.0',
            'Nutrisi untuk Anak Sekolah',
            'Skandal Politik Terbaru yang Menggemparkan',
            'Festival Film Internasional di Jakarta',
            'Inovasi Terbaru di Dunia Gadget'
        ];

        $kontenContoh = '<p>Artikel lengkap tentang topik ini. Ini adalah konten contoh yang dihasilkan secara otomatis untuk keperluan pengembangan dan pengujian sistem. Artikel ini berisi informasi fiktif yang dibuat menggunakan data sampel.</p><p>Anda dapat mengedit atau mengganti konten ini melalui dashboard admin.</p>';

        foreach ($judulBerita as $judul) {
            $category = $allCategories->random();
            $author = $allUsers->random();
            $status = ['draft', 'published'][rand(0, 1)];
            $publishedAt = $status === 'published' ? now()->subDays(rand(0, 30)) : null;

            $news = News::create([
                'title' => $judul,
                'excerpt' => $faker->sentence(12),
                'content' => $kontenContoh,
                'author_id' => $author->id,
                'category_id' => $category->id,
                'status' => $status,
                'published_at' => $publishedAt,
            ]);

            // Lampirkan 2-4 tag acak
            $selectedTags = $allTags->random(rand(2, 4))->pluck('id');
            $news->tags()->attach($selectedTags);
        }

        $this->command->info('Data berita contoh berhasil diisi!');
        $this->command->info('Login sebagai:');
        $this->command->info('Admin: admin@berita.com / password123');
        $this->command->info('Penulis: penulis@berita.com / password123');
    }
}