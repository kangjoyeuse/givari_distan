<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ComplaintController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Public/ComplaintForm');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $data['user_id'] = auth()->id(); // Null if not logged in
        $data['status'] = 'received';

        Complaint::create($data);

        return redirect()->back()->with('success', 'Pengaduan Anda berhasil dikirim. Kami akan segera menindaklanjuti laporan Anda.');
    }
}
