<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Program::with('category');

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by program type
        if ($request->filled('type')) {
            $query->where('program_type', $request->type);
        }

        $programs = $query->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'title' => $p->title,
                'excerpt' => $p->excerpt,
                'program_type' => $p->program_type,
                'status' => $p->status,
                'budget' => $p->budget,
                'target_beneficiaries' => $p->target_beneficiaries,
                'current_beneficiaries' => $p->current_beneficiaries,
                'start_date' => optional($p->start_date)->toDateString(),
                'end_date' => optional($p->end_date)->toDateString(),
                'featured_image' => $p->featured_image,
                'category' => $p->category ? [
                    'id' => $p->category->id,
                    'name' => $p->category->name,
                ] : null,
                'created_at' => optional($p->created_at)->toDateTimeString(),
            ]);

        $categories = Category::where('type', 'program')->orderBy('name')->get();

        return Inertia::render('Admin/Programs/Index', [
            'programs' => $programs,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status', 'type']),
        ]);
    }

    public function create(): Response
    {
        $categories = Category::where('type', 'program')->orderBy('name')->get();

        return Inertia::render('Admin/Programs/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:programs,slug'],
            'excerpt' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'program_type' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'target_beneficiaries' => ['nullable', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_link' => ['nullable', 'url'],
            'requirements' => ['nullable', 'string'],
            'documents_needed' => ['nullable', 'string'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published,ongoing,completed,cancelled'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('programs', 'public');
            $data['featured_image'] = $path;
        }

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dibuat');
    }

    public function edit(Program $program): Response
    {
        $program->load('category');
        $categories = Category::where('type', 'program')->orderBy('name')->get();

        return Inertia::render('Admin/Programs/Edit', [
            'program' => [
                'id' => $program->id,
                'title' => $program->title,
                'slug' => $program->slug,
                'excerpt' => $program->excerpt,
                'description' => $program->description,
                'content' => $program->content,
                'category_id' => $program->category_id,
                'program_type' => $program->program_type,
                'budget' => $program->budget,
                'target_beneficiaries' => $program->target_beneficiaries,
                'current_beneficiaries' => $program->current_beneficiaries,
                'start_date' => $program->start_date?->format('Y-m-d'),
                'end_date' => $program->end_date?->format('Y-m-d'),
                'registration_link' => $program->registration_link,
                'requirements' => $program->requirements,
                'documents_needed' => $program->documents_needed,
                'contact_person' => $program->contact_person,
                'contact_phone' => $program->contact_phone,
                'contact_email' => $program->contact_email,
                'location' => $program->location,
                'status' => $program->status,
                'featured_image' => $program->featured_image,
                'seo_title' => $program->seo_title,
                'seo_description' => $program->seo_description,
                'seo_keywords' => $program->seo_keywords,
            ],
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:programs,slug,' . $program->id],
            'excerpt' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'program_type' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'target_beneficiaries' => ['nullable', 'integer', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_link' => ['nullable', 'url'],
            'requirements' => ['nullable', 'string'],
            'documents_needed' => ['nullable', 'string'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published,ongoing,completed,cancelled'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        // Handle featured image removal
        if ($request->boolean('remove_image') && $program->featured_image) {
            Storage::disk('public')->delete($program->featured_image);
            $data['featured_image'] = null;
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($program->featured_image) {
                Storage::disk('public')->delete($program->featured_image);
            }
            $path = $request->file('featured_image')->store('programs', 'public');
            $data['featured_image'] = $path;
        }

        unset($data['remove_image']);

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diupdate');
    }

    public function destroy(Program $program): RedirectResponse
    {
        // Delete featured image
        if ($program->featured_image) {
            Storage::disk('public')->delete($program->featured_image);
        }

        $program->delete();
        return back()->with('success', 'Program berhasil dihapus');
    }
}
