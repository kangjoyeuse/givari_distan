<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Event;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'events' => Event::count(),
            'complaints' => Complaint::count(),
            'visitors' => 12540, // Mock data - could be from analytics
        ];

        $recentActivities = [
            [
                'activity' => 'Pengajuan bantuan pupuk',
                'user' => 'Petani Sukatani',
                'time' => '2 menit lalu',
                'status' => 'pending',
                'badge' => 'bg-yellow-500'
            ],
            [
                'activity' => 'Pendaftaran kelompok tani baru',
                'user' => 'Kelompok Tani Maju',
                'time' => '15 menit lalu',
                'status' => 'approved',
                'badge' => 'bg-green-500'
            ],
            [
                'activity' => 'Pengajuan izin pertanian',
                'user' => 'Petani Widya',
                'time' => '1 jam lalu',
                'status' => 'processing',
                'badge' => 'bg-blue-500'
            ],
            [
                'activity' => 'Posting berita baru',
                'user' => 'Admin Kominfo',
                'time' => '2 jam lalu',
                'status' => 'published',
                'badge' => 'bg-green-500'
            ],
        ];

        $weeklyStats = [
            'bantuan' => ['count' => 42, 'percentage' => 75],
            'petani' => ['count' => 18, 'percentage' => 45],
            'berita' => ['count' => Post::where('created_at', '>=', now()->subWeek())->count(), 'percentage' => 30],
            'keluhan' => ['count' => Complaint::where('created_at', '>=', now()->subWeek())->count(), 'percentage' => 20],
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'weeklyStats' => $weeklyStats,
        ]);
    }
}
