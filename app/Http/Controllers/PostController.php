<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Jobs\PruneOldPostsJob;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::withTrashed()->paginate(5);

        return view('Post.index', [
            'posts' => $posts,
        ]);
    }

    public function show(Post $post)
    {
        $post->load('comments');

        return view('Post.show', compact('post'));
    }

    public function create()
    {
        $users = User::all();

        return view('Post.create', [
            'users' => $users,
        ]);
    }

    public function store(StorePostRequest $request)
    {
        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'image' => $request->file('image'),
        ]);

        return to_route('posts.index');
    }

    public function edit(Post $post)
    {
        $users = User::all();

        return view('Post.edit', [
            'post' => $post,
            'users' => $users,
        ]);
    }

    public function update(Post $post, StorePostRequest $request)
    {
        $post->update([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => $request->user_id,
            'image' => $request->file('image'),
        ]);

        return to_route('posts.index');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return to_route('posts.index');
    }

    public function restore(Post $post)
    {
        $post->restore();

        return to_route('posts.index');
    }

    public function pruneOldPosts()
    {
        PruneOldPostsJob::dispatch();

        return to_route('posts.index')->with('success', 'Pruning job has been queued!');
    }
}
