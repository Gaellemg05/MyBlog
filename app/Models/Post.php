<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * The Post Model
 * Think of this as the blueprint for every "Post" in your blog.
 * It talks to the 'posts' table in your database.
 */
class Post extends Model
{
    use HasFactory;

    /**
     * The $fillable array tells Laravel which pieces of information 
     * we are allowed to save to the database at once.
     * This is for security, to prevent "mass assignment" hacks.
     */
    protected $fillable = [
        'user_id',    // The ID of the person who wrote the post
        'title',      // The headline of the post
        'content',    // The actual story or text
        'image',      // The path to the uploaded image
        'is_publish', // Whether the post is live or a draft
    ];

    /**
     * Relationship: A Post belongs to a User.
     * This allows us to do things like $post->user->name to see who wrote it.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A Post can have many Likes.
     * This allows us to count how many people liked it: $post->likes->count()
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Relationship: A Post can have many Comments.
     * Note: 'posts_id' is specified here because we used that name in the comments table.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class, 'posts_id');
    }

    /**
     * Helper Method: Check if a specific user has liked this post.
     * It returns true or false.
     */
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }
}
