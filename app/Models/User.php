<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'website',
        'twiter_handle',
        'github_handle',
        'linkdin_handle',
        'role',
        'is_active',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $cast =[
    
        'email_verified_at'=>'datetime',
        'is_active'=>'boolean',
    ];

    
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        'name', 'email', 'password', 'avatar', 'bio', 'website',
        'twitter_handle', 'github_handle', 'linkedin_handle', 'role', 'is_active'
        ];
    }
    
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }
}
