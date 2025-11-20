<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_thumbnail',
        'post_title',
        'post_slug',
        'post_author',
        'post_date',
        'post_content',
        'post_status',
        'post_type',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'post_author');
    }
}
