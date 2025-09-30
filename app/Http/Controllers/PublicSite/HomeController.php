<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Event;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // Get published posts (including both published and draft for now)
        $posts = Post::whereIn('status', ['published', 'draft'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'excerpt', 'type', 'status', 'published_at', 'created_at']);

        // Get upcoming and recent events
        $events = Event::whereIn('status', ['published', 'draft'])
            ->where('start_date', '>=', now()->subDays(30)) // Show events from last 30 days
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'description', 'start_date', 'end_date', 'location', 'status']);

        return Inertia::render('Public/Home', [
            'posts' => $posts,
            'events' => $events,
        ]);
    }
}
