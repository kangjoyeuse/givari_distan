<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        $events = Event::query()
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'excerpt' => $e->excerpt,
                'status' => $e->status,
                'start_date' => optional($e->start_date)->toDateString(),
                'end_date' => optional($e->end_date)->toDateString(),
                'location' => $e->location,
                'published_at' => optional($e->published_at)->toDateTimeString(),
                'created_at' => optional($e->created_at)->toDateTimeString(),
            ]);

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Events/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        
        // Auto-set published_at when status is published
        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }
        
        Event::create($data);
        return redirect()->route('admin.events.index')->with('success', 'Event created');
    }

    public function edit(Event $event): Response
    {
        return Inertia::render('Admin/Events/Edit', [
            'event' => $event,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['title']);
        
        // Auto-set published_at when status changes to published
        if ($data['status'] === 'published' && $event->status !== 'published') {
            $data['published_at'] = now();
        }
        
        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event updated');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();
        return back()->with('success', 'Event deleted');
    }
}
