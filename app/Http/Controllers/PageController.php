<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Post;

class PageController extends Controller
{
	public function index()
   {
    // Ambil data post_type = 'post' + urutkan terbaru + pagination
    $posts = Post::where('post_type', 'post')
        ->orderBy('created_at', 'desc')
        ->paginate(6); // bebas mau 6, 9, 12

    return view('p.index', compact('posts'));
   }

    public function show($slug)
   {
    // cari menu berdasarkan URL yang mengandung slug
    $menu = Menu::where('url', 'like', '%/page/' . $slug)->first();

    // jika tidak ada menu, tetap coba cari post langsung
    if (!$menu) {
        $post = Post::where('post_slug', $slug)->first();
        if (!$post) {
            abort(404);
        }

        $menu = null; // tidak terkait menu
        $breadcrumbs = [];
    } else {
        // ambil post terkait menu
        $post = $menu->post ?? Post::where('post_slug', $slug)->first();
        if (!$post) {
            abort(404);
        }

        // ambil breadcrumb (parent menu, kalau ada)
        $breadcrumbs = [];
        $parent = $menu->parent;
        while ($parent) {
            $breadcrumbs[] = $parent;
            $parent = $parent->parent;
        }
        $breadcrumbs = array_reverse($breadcrumbs);
    }

    return view('p.show', compact('menu', 'post', 'breadcrumbs'));
    }
}

