<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index() { 
        $posts = Post::all();
        return view ('index', [
            'posts' => $posts,
            'title' => 'Posts',
        ]);
    }

    public function create() {
        return view('create', [
            'title' => 'Creat Post',
        ]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'title' => ['required', 'max:255'],
            'slug' => ['required', 'unique:posts', 'max:255'],
            'content' => ['required', 'min:5'],
        ]);

        Post::create($validatedData);

        return back()->with('success', 'Post created succefully');
    }
}
