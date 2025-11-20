<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'url', 'post_id', 'parent_id', 'position', 'is_active',
    ];

    public function childrenRecursive()
    {
       return $this->children()->with('childrenRecursive');
    }

    // Relasi ke post
    public function post()
    {
            return $this->belongsTo(Post::class, 'post_id');
    }
	
    // Relasi ke anak menu
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('position');
    }

    // Relasi ke parent menu
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    // Setter otomatis untuk URL
    public static function boot()
    {
        parent::boot();
    
		view()->composer('partials.navigation', function ($view) {
 	       $menus = Menu::with('post')
 	           ->where('is_active', 1)
 	           ->orderBy('position')
 	           ->get();

  	    $view->with('menus', $menus);
 	    });
		
        static::saving(function ($menu) {
            // Jika punya post_id, buat url otomatis berdasarkan slug
            if ($menu->post_id) {
                $post = $menu->post;
                if ($post) {
                    $menu->url = url('/page/' . $post->slug);
                }
            }

            // Jika URL kosong, isi dengan #
            if (empty($menu->url)) {
                $menu->url = '#';
            }

            // Hindari duplikasi URL
            $exists = Menu::where('url', $menu->url)
                ->where('id', '!=', $menu->id)
                ->exists();
            if ($exists) {
                $menu->url = $menu->url . '-' . Str::random(4);
            }
        });
    }
}

