<?php

use Illuminate\Support\Facades\Schedule;
use App\Jobs\PruneOldPostsJob;

Schedule::job(new PruneOldPostsJob)->dailyAt('00:00');