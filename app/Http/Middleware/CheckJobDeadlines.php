<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Job;
use Illuminate\Support\Facades\Cache;

class CheckJobDeadlines
{
    /**
     * Handle an incoming request.
     *
     * Ensures any active jobs with passed deadlines are transitioned to 'Expired' status in MySQL.
     * Throttled with Cache::add so database queries run at most once every 60 seconds across requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Execute deadline expiry at most once every 60 seconds
        if (Cache::add('job_deadlines_checked_timestamp', now()->timestamp, 60)) {
            Job::expireDeadlines();
        }

        return $next($request);
    }
}
