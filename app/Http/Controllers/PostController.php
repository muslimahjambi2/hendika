<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $posts = Post::with('author')->latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin/posts.create');
    }

    public function store(Request $request)
{
    try {
        // ✅ 1. Validasi input
        $validated = $request->validate([
            'post_title' => 'required|string|max:255',
            'post_content' => 'required|string',
            'post_status' => 'required|in:draft,published',
            'post_type' => 'required|string|max:50',
            'post_date' => 'nullable|date',
            'post_thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);
		
        // 👉 Tambahkan di sini untuk cek hasil validasi
        // dd($validated);

        // Buat slug unik otomatis berdasarkan judul
        $baseSlug = Str::slug($request->post_title);
        $slug = $baseSlug;
        $counter = 1;

        while (Post::where('post_slug', $slug)->exists()) {
           $slug = $baseSlug . '-' . $counter++;
        }
	    $validated['post_slug'] = $slug;

		
		
        // ✅ 2. Upload gambar jika ada
        if ($request->hasFile('post_thumbnail')) {
            $validated['post_thumbnail'] = $request->file('post_thumbnail')->store('thumbnails', 'public');
        }

        // ✅ 3. Isi otomatis penulis & tanggal
        $validated['post_author'] = auth()->id();
        $validated['post_date'] = $validated['post_date'] ?? now();

        // ✅ 4. Simpan ke database
        Post::create($validated);

        // ✅ 5. Jika sukses
        return redirect()->route('post.index')->with('success', 'Artikel berhasil ditambahkan!');

    } catch (\Throwable $e) {
        // ❌ Jika gagal
        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal menambahkan artikel: ' . $e->getMessage());
    }
}

// Upload handler untuk gambar di TinyMCE
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('uploads', 'public');
            $url = asset('storage/' . $path);
            return response()->json(['location' => $url]);
        }
        return response()->json(['error' => 'Upload gagal'], 422);
    }
	
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {

        $validated = $request->validate([
            'post_thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'post_title' => 'required|string|max:255',
            'post_content' => 'required',
            'post_status' => 'required',
            'post_type' => 'required',
        ]);

        if ($request->hasFile('post_thumbnail')) {
            if ($post->post_thumbnail) {
                Storage::disk('public')->delete($post->post_thumbnail);
            }
            $validated['post_thumbnail'] = $request->file('post_thumbnail')->store('thumbnails', 'public');
        }

        $post->update($validated);

        return redirect()->route('post.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->post_thumbnail) {
            Storage::disk('public')->delete($post->post_thumbnail);
        }
        $post->delete();
        return redirect()->route('post.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
