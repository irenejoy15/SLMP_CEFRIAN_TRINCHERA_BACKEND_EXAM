<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Http;
use App\Http\Resources\PostIndexResource;
class PostController extends Controller
{
    public function index(){
        $response = Http::get(env('APP_TYPICODE_URL') . '/posts');
        $response_data = $response->json();
        $posts_all = Post::all();
        
        $posts_new_data = PostIndexResource::collection($posts_all)->collection;
        $post_typicode_data = $response_data;

        // Merge arrays
        $merged_array = array_merge($posts_new_data->toArray(), $post_typicode_data);

        return response()->json([
            'posts' => $merged_array,
            'message' => 'LIST LOADED',
        ], 200);
    }

    public function create(Request $request){
        $post = new Post;
        $post->title = $request->input('title');
        
        $data = array(
            'title' => $post->title,
        );
        Post::create($data);
       
        $response = Http::post(env('APP_TYPICODE_URL') . '/posts', $post);

        if ($response->successful()) {
            return $response->json(); // Returns the created object with new ID
        }
        return response()->json(['error' => 'Failed to create post'], 500);
    }
}
