<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class PruneOldPostsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function handle(): void
    {
        $cutoffDate = Carbon::now()->subYears(2);

        $deletedCount = Post::withTrashed()
            ->where('created_at', '<=', $cutoffDate)
            ->forceDelete();

        Log::info("PruneOldPostsJob: deleted {$deletedCount} posts older than 2 years.");
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('PruneOldPostsJob failed: ' . $exception->getMessage());
    }
}