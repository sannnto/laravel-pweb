<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

abstract class Controller
{
    public function index(){
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    
}
