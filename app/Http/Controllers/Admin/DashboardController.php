<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Page;
use App\Models\Event;
use App\Models\Program;
use App\Models\Complaint;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Main Statistics
        $stats = [
            'posts' => Post::count(),
            'pages' => Page::count(),
            'events' => Event::count(),
            'programs' => Program::count(),
            'complaints' => Complaint::count(),
            'complaintsPending' => Complaint::where('status', 'pending')->count(),
        ];

        // Recent Activities - Get real data from database
        $recentPosts = Post::latest()->take(2)->get();
        $recentComplaints = Complaint::latest()->take(2)->get();
        
        $recentActivities = collect();
        
        foreach ($recentPosts as $post) {
            $recentActivities->push([
                'activity' => 'Berita baru: ' . \Illuminate\Support\Str::limit($post->title, 40),
                'user' => 'Admin',
                'time' => $post->created_at->diffForHumans(),
                'status' => $post->status,
                'badge' => $post->status === 'published' ? 'bg-green-500' : 'bg-gray-500',
                'type' => 'post'
            ]);
        }
        
        foreach ($recentComplaints as $complaint) {
            $statusBadge = match($complaint->status) {
                'pending' => 'bg-yellow-500',
                'processed' => 'bg-blue-500',
                'resolved' => 'bg-green-500',
                'rejected' => 'bg-red-500',
                default => 'bg-gray-500'
            };
            
            $recentActivities->push([
                'activity' => 'Pengaduan: ' . \Illuminate\Support\Str::limit($complaint->subject ?? 'Tanpa subjek', 40),
                'user' => $complaint->name,
                'time' => $complaint->created_at->diffForHumans(),
                'status' => $complaint->status,
                'badge' => $statusBadge,
                'type' => 'complaint'
            ]);
        }
        
        $recentActivities = $recentActivities->sortByDesc('time')->take(6)->values();

        // Weekly Statistics
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        
        $postsThisWeek = Post::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $eventsThisWeek = Event::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $complaintsThisWeek = Complaint::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $programsThisWeek = Program::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        
        $maxWeekly = max($postsThisWeek, $eventsThisWeek, $complaintsThisWeek, $programsThisWeek, 1);
        
        $weeklyStats = [
            'posts' => [
                'count' => $postsThisWeek,
                'percentage' => round(($postsThisWeek / $maxWeekly) * 100)
            ],
            'events' => [
                'count' => $eventsThisWeek,
                'percentage' => round(($eventsThisWeek / $maxWeekly) * 100)
            ],
            'programs' => [
                'count' => $programsThisWeek,
                'percentage' => round(($programsThisWeek / $maxWeekly) * 100)
            ],
            'complaints' => [
                'count' => $complaintsThisWeek,
                'percentage' => round(($complaintsThisWeek / $maxWeekly) * 100)
            ],
        ];

        // Monthly Chart Data - Last 6 months
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'posts' => Post::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'events' => Event::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'complaints' => Complaint::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
            ];
        }

        // Status Distribution
        $statusDistribution = [
            'posts' => [
                'published' => Post::where('status', 'published')->count(),
                'draft' => Post::where('status', 'draft')->count(),
            ],
            'complaints' => [
                'pending' => Complaint::where('status', 'pending')->count(),
                'processed' => Complaint::where('status', 'processed')->count(),
                'resolved' => Complaint::where('status', 'resolved')->count(),
                'rejected' => Complaint::where('status', 'rejected')->count(),
            ],
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'weeklyStats' => $weeklyStats,
            'monthlyData' => $monthlyData,
            'statusDistribution' => $statusDistribution,
        ]);
    }
}
