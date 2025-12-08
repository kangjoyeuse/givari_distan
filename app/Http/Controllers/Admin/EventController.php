<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Event::with('category');

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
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

        $events = $query->latest('start_date')
            ->paginate(15)
            ->withQueryString()
            ->through(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'description' => $e->description,
                'status' => $e->status,
                'start_date' => optional($e->start_date)->toDateTimeString(),
                'end_date' => optional($e->end_date)->toDateTimeString(),
                'location' => $e->location,
                'featured_image' => $e->featured_image,
                'category' => $e->category ? [
                    'id' => $e->category->id,
                    'name' => $e->category->name,
                ] : null,
                'max_participants' => $e->max_participants,
                'registered_count' => $e->registered_count,
                'created_at' => optional($e->created_at)->toDateTimeString(),
            ]);

        $categories = Category::where('type', 'event')->orderBy('name')->get();

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function create(): Response
    {
        $categories = Category::where('type', 'event')->orderBy('name')->get();

        return Inertia::render('Admin/Events/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:events,slug'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:draft,published,scheduled,cancelled'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('events', 'public');
            $data['featured_image'] = $path;
        }

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat');
    }

    public function edit(Event $event): Response
    {
        $event->load('category');
        $categories = Category::where('type', 'event')->orderBy('name')->get();

        return Inertia::render('Admin/Events/Edit', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'description' => $event->description,
                'content' => $event->content,
                'category_id' => $event->category_id,
                'start_date' => $event->start_date?->format('Y-m-d'),
                'end_date' => $event->end_date?->format('Y-m-d'),
                'location' => $event->location,
                'max_participants' => $event->max_participants,
                'registered_count' => $event->registered_count,
                'contact_person' => $event->contact_person,
                'contact_phone' => $event->contact_phone,
                'status' => $event->status,
                'featured_image' => $event->featured_image,
                'seo_title' => $event->seo_title,
                'seo_description' => $event->seo_description,
                'seo_keywords' => $event->seo_keywords,
            ],
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:events,slug,' . $event->id],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:draft,published,scheduled,cancelled'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        // Handle featured image removal
        if ($request->boolean('remove_image') && $event->featured_image) {
            Storage::disk('public')->delete($event->featured_image);
            $data['featured_image'] = null;
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($event->featured_image) {
                Storage::disk('public')->delete($event->featured_image);
            }
            $path = $request->file('featured_image')->store('events', 'public');
            $data['featured_image'] = $path;
        }

        unset($data['remove_image']);

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diupdate');
    }

    public function destroy(Event $event): RedirectResponse
    {
        // Delete featured image
        if ($event->featured_image) {
            Storage::disk('public')->delete($event->featured_image);
        }

        $event->delete();
        return back()->with('success', 'Event berhasil dihapus');
    }
}

