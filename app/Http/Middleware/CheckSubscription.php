<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$types  // أنواع الاشتراك المسموح بها
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$types): Response
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $subscription = $user->subscriptions()
            ->whereIn('type', $types)
            ->where('end_date', '>=', Carbon::now())    
            ->latest('end_date') 
            ->first();

        if (!$subscription) {
            return response()->json(['message' => 'No valid subscription'], 403);
        }

        if (Carbon::parse($subscription->end_date)->lt(Carbon::now())) {
            return response()->json(['message' => 'Subscription expired'], 403);
        }

        return $next($request);
    }
}
