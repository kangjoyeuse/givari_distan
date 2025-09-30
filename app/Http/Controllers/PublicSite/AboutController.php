<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;

class AboutController extends Controller
{
    public function index()
    {
        // Ambil halaman statis untuk About section
        $aboutPage = Page::where('slug', 'tentang-kami')->first();
        $servicePage = Page::where('slug', 'layanan-publik')->first();
        
        return Inertia::render('Public/About', [
            'about' => [
                'profile' => $aboutPage->content ?? 'Profil dinas belum tersedia.',
                'visimisi' => $servicePage->content ?? 'Visi dan misi belum tersedia.',
                'structure' => 'Struktur organisasi akan segera diperbarui.'
            ]
        ]);
    }
}
