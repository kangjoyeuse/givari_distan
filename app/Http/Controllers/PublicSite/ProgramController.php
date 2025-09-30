<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Inertia\Inertia;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->get();

        return Inertia::render('Public/Programs', [
            'programs' => $programs,
        ]);
    }
}
