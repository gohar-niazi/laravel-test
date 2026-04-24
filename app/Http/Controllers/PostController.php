<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role == 'admin') {
            $posts = Post::latest()->get();
        } else {
            $posts = $user->posts()->latest()->get();
        }

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        auth()->user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully');
    }

    public function destroy(Post $post)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $post->delete();

        return back()->with('success', 'Post deleted');
    }
}
