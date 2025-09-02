<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name', 'slug', 'description', 'color', 'icon', 'meta_title', 'meta_description', 'is active', 'sort_order' 
    ];

    protected $casts =[
        'is_active'=>'boolean',
    ];

    //Auto-generate slug
    public function setNameAttribute($value){
        $this->attributes['name'] = $slug;
        $this->attributes['slug'] = Str::slug($value);
    }

    //relations
    public function posts(){
        return $this->hasMany(Post::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

}
