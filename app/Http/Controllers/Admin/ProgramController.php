<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    public function index(Request $request): Response
    {
        $programs = Program::query()
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'title' => $p->title,
                'status' => $p->status,
                'start_date' => optional($p->start_date)->toDateString(),
                'end_date' => optional($p->end_date)->toDateString(),
            ]);

        return Inertia::render('Admin/Programs/Index', [
            'programs' => $programs,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Programs/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_link' => ['nullable', 'url'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        Program::create($data);
        return redirect()->route('admin.programs.index')->with('success', 'Program created');
    }

    public function edit(Program $program): Response
    {
        return Inertia::render('Admin/Programs/Edit', [
            'program' => $program,
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_link' => ['nullable', 'url'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        $program->update($data);
        return redirect()->route('admin.programs.index')->with('success', 'Program updated');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();
        return back()->with('success', 'Program deleted');
    }
}
