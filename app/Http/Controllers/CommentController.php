<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(Post $post)
    {
        $post->comments()->create([
            'content' => request()->content,
        ]);

        return to_route('posts.show', $post->id);
    }

    public function edit(Comment $comment)
    {
        return view('Comment.edit', [
            'comment' => $comment,
        ]);
    }

    public function update(Comment $comment)
    {
        $comment->update([
            'content' => request()->content,
        ]);

        return to_route('posts.show', $comment->commentable->id);
    }

    public function destroy(Comment $comment)
    {
        $postId = $comment->commentable->id;

        $comment->delete();

        return to_route('posts.show', $postId);
    }
}
