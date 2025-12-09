<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
 

class PostController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:5',
            'content' => 'required|max:200',
        ]);

        // Assuming you have an authenticated user
        $post = new Post();
        $post->title = $validated['title'];
        $post->content = $validated['content'];
        $post->author_id = $request->user()->id; // Set the author to the currently authenticated user
        $post->save();

        return redirect()->route('dashboard')->with('success', 'Your post was successful');
    }

}
