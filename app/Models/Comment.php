<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * The Comment Model
 * This represents a single comment left on a post.
 */
class Comment extends Model
{
    use HasFactory;

    /**
     * Fields we can save in the database for a comment.
     */
    protected $fillable = [
        'content',  // The text of the comment
        'posts_id', // Which post it belongs to
        'users_id', // Which user wrote it
    ];

    /**
     * Relationship: A Comment belongs to a User.
     * Tells Laravel that the 'users_id' column connects to the Users table.
     */
    public function user() {
        return $this->belongsTo(User::class, 'users_id');
    }

    /**
     * Relationship: A Comment belongs to a Post.
     * Tells Laravel that the 'posts_id' column connects to the Posts table.
     */
    public function post() {
        return $this->belongsTo(Post::class, 'posts_id');
    }
}
