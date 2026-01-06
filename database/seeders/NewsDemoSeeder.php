<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Category;
use App\Models\Tag;
use App\Models\News;

class NewsDemoSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat user (penulis)
        $user = User::factory()->create([
            'name' => 'Robert Penulis',
            'email' => 'robert@berita.com',
            'password' => bcrypt('password123'),
        ]);

        // 2. Buat profile
        Profile::create([
            'user_id' => $user->id,
            'bio' => 'Penulis teknologi dan gadget.',
            'phone' => '081234567890',
            'photo_url' => 'https://via.placeholder.com/150',
        ]);

        // 3. Buat kategori
        $category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        // 4. Buat tag
        $tag1 = Tag::create(['name' => 'AI', 'slug' => 'ai']);
        $tag2 = Tag::create(['name' => 'Gadget', 'slug' => 'gadget']);

        // 5. Buat berita
        $news = News::create([
            'title' => 'Masa Depan Kecerdasan Buatan',
            'excerpt' => 'AI akan mengubah cara kita bekerja dalam 5 tahun ke depan.',
            'content' => '<p>Artikel lengkap tentang kecerdasan buatan...</p>',
            'author_id' => $user->id,
            'category_id' => $category->id,
            'status' => 'published',
            'published_at' => now(),
        ]);

        // 6. Hubungkan berita dengan tag
        $news->tags()->attach([$tag1->id, $tag2->id]);
    }
}