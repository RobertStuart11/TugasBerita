<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use App\Models\Tag;

class NewsAdminController extends Controller
{
    public function index()
    {
        $newsList = News::with('author', 'category')->latest()->paginate(10);
        return view('news.index', compact('newsList'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('news.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'required_if:status,published|nullable|date',
        ]);

        $news = News::create([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'author_id' => auth()->id(),
            'category_id' => $request->category_id,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? $request->published_at : null,
        ]);

        // Simpan tag (jika ada)
        if ($request->tags) {
            $news->tags()->attach($request->tags);
        }

        return redirect()->route('news.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(News $news)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('news.edit', compact('news', 'categories', 'tags'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'required_if:status,published|nullable|date',
        ]);

        $news->update([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? $request->published_at : null,
        ]);

        // Update tag
        if ($request->tags) {
            $news->tags()->sync($request->tags);
        } else {
            $news->tags()->detach();
        }

        return redirect()->route('news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(News $news)
    {
        $news->tags()->detach();
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Berita berhasil dihapus!');
    }
}