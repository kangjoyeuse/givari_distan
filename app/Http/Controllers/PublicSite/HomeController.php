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
        // Get published posts only with cover image
        $posts = Post::with(['cover', 'category'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'excerpt', 'type', 'status', 'published_at', 'created_at', 'cover_id', 'category_id', 'featured_image']);

        // Get upcoming and recent events
        $events = Event::where('status', 'published')
            ->where('start_date', '>=', now()->subDays(30))
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'description', 'start_date', 'end_date', 'location', 'status']);

        return Inertia::render('Public/Home', [
            'posts' => $posts,
            'events' => $events,
        ]);
    }
}
