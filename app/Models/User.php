<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * The User Model
 * This represents a person who can log into your blog.
 * It extends Authenticatable, which means it has special powers for Login/Logout.
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Fields that we can fill using User::create().
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Fields that should be hidden when we turn a user into JSON (security).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tells Laravel to treat these fields as special types (like dates or objects).
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Automatically hashes passwords for us
    ];

    /**
     * Relationship: A User can have many Posts.
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
