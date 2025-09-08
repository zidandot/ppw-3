<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function boomsport(){
        return view('boom');
    }
    public function posts(){
        return view('posts');
    }
}
