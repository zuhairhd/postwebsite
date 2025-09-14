<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /posts
    public function index()
    {
        $posts = Post::latest('created_at')->paginate(10);    // newest first, 10 per page
        return view('posts.index', compact('posts'));         // pass $posts to the view
    }

    // GET /posts/create
    public function create()
    {
        return view('posts.create');                          // show the "new post" form
    }

    // POST /posts
    public function store(Request $request)
    {
        // validate incoming data (returns only valid fields)
        $validated = $request->validate([
            'title'        => ['required','string','max:255'],
            'body'         => ['required','string'],
            'published_at' => ['nullable','date'],
        ]);

        Post::create($validated);                             // safe mass-assign
        return redirect()->route('posts.index')
                         ->with('status', 'Post created');
    }

    // GET /posts/{post}
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // GET /posts/{post}/edit
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));           // edit form, prefilled
    }

    // PUT/PATCH /posts/{post}
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title'        => ['required','string','max:255'],
            'body'         => ['required','string'],
            'published_at' => ['nullable','date'],
        ]);

        $post->update($validated);                            // safe mass-assign update
        return redirect()->route('posts.show', $post)
                         ->with('status', 'Post updated');
    }

    // DELETE /posts/{post}
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')
                         ->with('status', 'Post deleted');
    }
}
