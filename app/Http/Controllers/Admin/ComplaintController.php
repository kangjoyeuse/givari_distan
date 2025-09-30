<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::orderByDesc('created_at')->paginate(20);
        return Inertia::render('Admin/Complaints/Index', [
            'complaints' => $complaints,
        ]);
    }

    public function update(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:received,processing,done',
        ]);
        $complaint->status = $request->status;
        $complaint->save();
        return redirect()->back()->with('success', 'Status pengaduan diperbarui.');
    }
}
