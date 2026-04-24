<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * The Like Model
 * A very simple model that records who liked which post.
 */
class Like extends Model
{
    use HasFactory;

    /**
     * We only need to store the user's ID and the post's ID.
     */
    protected $fillable = [
        'user_id',
        'post_id',
    ];

    /**
     * Relationship: A Like belongs to a User.
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: A Like belongs to a Post.
     */
    public function post() {
        return $this->belongsTo(Post::class);
    }
}
