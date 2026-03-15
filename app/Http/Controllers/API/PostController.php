<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->paginate(5);

        return PostResource::collection($posts);
    }

    public function show($id)
    {
        $post = Post::with('user')->find($id);

        if (! $post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        return new PostResource($post);
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'image' => $request->file('image'),
        ]);

        $post->load('user');

        return new PostResource($post);
    }

    public function update(StorePostRequest $request, $id)
    {
        $post = Post::with('user')->findOrFail($id);

        if (! $post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        $post->update([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'image' => $request->file('image'),
        ]);

        $post->load('user');

        return new PostResource($post);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if (! $post) {
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ], 200);
    }
}
