<?php

namespace App\Models;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{

    protected $fillable =[
        'title','slug','excerpt','content',
        'featured_image','featured_image_alt',
        'meta_title','meta_description','meta_keywords',
        'status','visibility','password',
        'published_at','scheduled_at',
        'author_id','category_id',
        'views_count','likes_count','comments_count','reading_time',
        'allow_comments','is_featured','is_sticky',
    ];

    protected $appends = ['is_liked', 'likes_count'];
    protected $with =['likedBy'];
    protected $casts = [
    'published_at' => 'datetime',
    'scheduled_at' => 'datetime',
    'allow_comments' => 'boolean',
    'is_featured'    => 'boolean',
    'is_sticky'      => 'boolean',
    ];

    
        // Auteur (User)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

     // Catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


        // Génération automatique du slug si non fourni
    protected static function booted()
    {
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    // Articles publiés
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }

    // Articles mis en avant
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Articles par auteur
    public function scopeByAuthor($query, $authorId)
    {
        return $query->where('author_id', $authorId);
    }
}

