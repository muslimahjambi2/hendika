<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Post;
use Illuminate\Http\Request;

class MenuController extends Controller
{
public function index()
{
    $menus = Menu::with('children')->orderBy('position')->get();

    return view('admin.menus.index', compact('menus'));
}


    public function create()
    {      
        // halaman (posts) bertipe 'page'
        $posts = Post::where('post_type', 'page')->get();

        // parent-level menu (menus yg tidak punya parent)
        $parents = Menu::whereNull('parent_id')->orderBy('position')->get();
        return view('admin.menus.create', compact('posts', 'parents'));
    }

    public function store(Request $request)
    {
       $request->validate([
        'name' => 'required|string|max:255',
        'position' => 'required|integer',
        'url' => 'nullable|string|max:255|unique:menus,url',
        'post_id' => 'nullable|exists:posts,id',
        'parent_id' => 'nullable|exists:menus,id',
      ]);

      $menu = new Menu();
      $menu->name = $request->name;
      $menu->parent_id = $request->parent_id;
      $menu->post_id = $request->post_id;
      $menu->position = $request->position;
      $menu->is_active = $request->has('is_active') ? 1 : 0;

      if ($request->post_id) {
        $post = Post::find($request->post_id);
        $menu->url = url('/page/' . $post->slug);
      } else {
        $menu->url = $request->url ?? '#';
      }

      $menu->save();

      return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');

    }

    public function edit(Menu $menu)
    {
        // halaman (posts) bertipe 'page'
        $posts = Post::where('post_type', 'page')->get();

        // parent-level menu, kecuali menu yang sedang diedit (agar tidak jadi parent dirinya sendiri)
        $parents = Menu::whereNull('parent_id')
                       ->where('id', '!=', $menu->id)
                       ->orderBy('position')
                       ->get();
		return view('admin.menus.edit', compact('menu', 'posts','parents'));
    }

    public function update(Request $request, \App\Models\Menu $menu)
    {
        $request->validate([
          'name' => 'required|string|max:255',
          'position' => 'required|integer',
          'url' => 'nullable|string|max:255|unique:menus,url,' . $menu->id,
          'post_id' => 'nullable|exists:posts,id',
          'parent_id' => 'nullable|exists:menus,id',
        ]);

        $menu->name = $request->name;
        $menu->parent_id = $request->parent_id;
        $menu->post_id = $request->post_id;
        $menu->position = $request->position;
        $menu->is_active = $request->has('is_active') ? 1 : 0;

        if ($request->post_id) {
          $post = Post::find($request->post_id);
          $menu->url = url('/page/' . $post->slug);
        } else {
           $menu->url = $request->url ?? '#';
        }

        $menu->save();
	
      return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate.');
    }

    public function destroy(Menu $menu)
    {
		
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');

    }
}
