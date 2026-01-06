<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('author', 'category', 'tags')
            ->where('status', 'published')
            ->latest('published_at');

        // Filter berdasarkan kategori
        if ($request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Ambil SEMUA berita (tanpa pagination)
        $newsList = $query->get(); // ✅ Diperbarui: paginate() → get()
        $allCategories = Category::all();

        return view('news.index', compact('newsList', 'allCategories'));
    }

    public function show(News $news)
    {
        if ($news->status !== 'published') {
            abort(404);
        }
        $news->load('author.profile', 'category', 'tags');
        return view('news.show', compact('news'));
    }
}