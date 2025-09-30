<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class PublicEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('status', 'published');

        // Filter by time period
        $period = $request->get('period', 'all');
        
        if ($period === 'upcoming') {
            $query->where('start_date', '>=', now());
        } elseif ($period === 'past') {
            $query->where('end_date', '<', now());
        } elseif ($period === 'this_month') {
            $query->whereMonth('start_date', now()->month)
                  ->whereYear('start_date', now()->year);
        } elseif ($period === 'ongoing') {
            $query->where('start_date', '<=', now())
                  ->where(function($q) {
                      $q->where('end_date', '>=', now())
                        ->orWhereNull('end_date');
                  });
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Order by start date
        if ($period === 'past') {
            $query->orderBy('start_date', 'desc');
        } else {
            $query->orderBy('start_date', 'asc');
        }

        $events = $query->paginate(20)->withQueryString();

        // Calculate statistics
        $stats = $this->getEventStatistics();

        return Inertia::render('Public/EventsIndexOptimized', [
            'events' => $events,
            'filters' => [
                'search' => $request->search,
                'period' => $period,
            ],
            'periods' => [
                'all' => 'Semua',
                'upcoming' => 'Mendatang',
                'ongoing' => 'Berlangsung',
                'this_month' => 'Bulan Ini',
                'past' => 'Selesai'
            ],
            'stats' => $stats
        ]);
    }

    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Get related events
        $relatedEvents = Event::where('status', 'published')
            ->where('id', '!=', $event->id)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'start_date', 'location']);

        return Inertia::render('Public/EventDetail', [
            'event' => $event,
            'relatedEvents' => $relatedEvents,
        ]);
    }

    private function getEventStatistics()
    {
        $now = now();
        
        return [
            'total' => Event::where('status', 'published')->count(),
            'upcoming' => Event::where('status', 'published')
                ->where('start_date', '>=', $now)
                ->count(),
            'thisMonth' => Event::where('status', 'published')
                ->whereMonth('start_date', $now->month)
                ->whereYear('start_date', $now->year)
                ->count(),
            'past' => Event::where('status', 'published')
                ->where('end_date', '<', $now)
                ->count(),
            'ongoing' => Event::where('status', 'published')
                ->where('start_date', '<=', $now)
                ->where(function($query) use ($now) {
                    $query->where('end_date', '>=', $now)
                          ->orWhereNull('end_date');
                })
                ->count(),
        ];
    }
}