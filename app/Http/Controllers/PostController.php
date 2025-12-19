<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

class PostController extends Controller {
    public function index() {
        $posts = Http::get(env('WP_API').'/wp/v2/posts')->json();
        return view('posts.index', compact('posts'));
    }
}
