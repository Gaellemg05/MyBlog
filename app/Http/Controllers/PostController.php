<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * The PostController
 * This handles everything related to Posts: showing them, creating them, 
 * liking them, and commenting on them.
 */
class PostController extends Controller
{
    /**
     * index() - Shows all the posts on the "Community" page.
     */
    public function index()
    {
        // Get all posts from the database, including the user who wrote them,
        // the likes they have, and the comments (with the comment author).
        // latest() sorts them by the newest first.
        $posts = Post::with(['user', 'likes', 'comments.user'])->latest()->get();
        
        // Send the posts to the 'posts.index' view.
        return view('posts.index', compact('posts'));
    }

    /**
     * show() - Shows a single post in detail.
     */
    public function show(Post $post)
    {
        // Load the extra information (user, likes, comments) for this specific post.
        $post->load(['user', 'likes', 'comments.user']);
        
        // Send the post to the 'posts.show' view.
        return view('posts.show', compact('post'));
    }

    /**
     * create() - Shows the post creation form.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * store() - Saves a new post to the database.
     */
    public function store(Request $request)
    {
        // 1. Validation: Make sure the user sent the right information.
        // If anything is wrong (e.g. title is empty), Laravel will automatically
        // send the user back with an error message.
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // 2. Save to Database
        Post::create([
            'user_id' => Auth::id(), // The ID of the logged-in user
            'title' => $request->title,
            'content' => $request->content,
            'is_publish' => true,
        ]);

        // 4. Redirect back to the index page with a success message.
        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    /**
     * like() - Handles liking or unliking a post.
     */
    public function like(Post $post)
    {
        // Check if the current user has already liked this post.
        $like = Like::where('post_id', $post->id)->where('user_id', Auth::id())->first();

        if ($like) {
            // If they already liked it, remove the like (Unlike).
            $like->delete();
        } else {
            // If they haven't liked it, create a new Like record.
            Like::create([
                'post_id' => $post->id,
                'user_id' => Auth::id(),
            ]);
        }

        // Go back to the page the user was on.
        return back();
    }

    /**
     * comment() - Saves a new comment for a post.
     */
    public function comment(Request $request, Post $post)
    {
        // Validate the comment text.
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Create the comment in the database.
        Comment::create([
            'posts_id' => $post->id,
            'users_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added!');
    }

    /**
     * destroy() - Deletes a post.
     */
    public function destroy(Post $post)
    {
        // Security check: Only the owner can delete their own post.
        if ($post->user_id !== Auth::id()) {
            abort(403); // Forbidden
        }

        // (No image to delete)

        // Remove the record from the database.
        $post->delete();

        return back()->with('success', 'Post deleted successfully!');
    }
}
