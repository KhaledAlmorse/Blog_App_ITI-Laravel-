<?php

namespace App\Rules;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MaxPostsPerUser implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $postCount = Post::where('user_id', $value)->count();

        if ($postCount >= 3) {
            $fail('This user already has 3 posts. No more posts are allowed.');
        }
    }
}
