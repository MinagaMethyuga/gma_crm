<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['attendees.user'])->withCount(['attendees as registered_count' => function ($q) {
            $q->where('status', 'registered');
        }])->latest()->get();

        $eventsJson = $events->map(fn ($e) => $this->formatEvent($e))->values();

        return view('admin.events.index', compact('events', 'eventsJson'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'cover_image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'address' => 'nullable|string|max:255',
            'hall_name' => 'nullable|string|max:255',
            'has_seating_capacity' => 'boolean',
            'seating_capacity' => 'nullable|required_if:has_seating_capacity,true|integer|min:1',
            'is_paid' => 'boolean',
            'is_public' => 'boolean',
            'price' => 'nullable|required_if_accepted:is_paid|numeric|min:0.50|max:100000',
            'public_price' => 'nullable|numeric|min:0.50|max:100000',
            'event_type' => 'required|in:gma,other',
            'format' => 'required|in:physical,virtual',
            'meeting_link' => 'nullable|required_if:format,virtual|url|max:2048',
            'website_link' => 'nullable|required_if:event_type,other|url',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['has_seating_capacity'] = $request->boolean('has_seating_capacity');
        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['is_public'] = $request->boolean('is_public');
        if ($validated['is_paid'] && $validated['is_public'] && ! $request->filled('public_price')) {
            return response()->json([
                'message' => 'The general visitor price is required for paid public events.',
                'errors' => ['public_price' => ['The general visitor price is required for paid public events.']],
            ], 422);
        }
        $validated['price'] = $validated['is_paid']
            ? (int) round(((float) $request->input('price')) * 100)
            : null;
        $validated['public_price'] = ($validated['is_paid'] && $validated['is_public'])
            ? (int) round(((float) $request->input('public_price')) * 100)
            : null;
        if (($validated['format'] ?? 'physical') !== 'virtual') {
            $validated['meeting_link'] = null;
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('events', 'public');
        }

        $event = Event::create($validated);

        return response()->json([
            'message' => 'Event created successfully.',
            'event' => $this->formatEvent($event),
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'cover_image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'address' => 'nullable|string|max:255',
            'hall_name' => 'nullable|string|max:255',
            'has_seating_capacity' => 'boolean',
            'seating_capacity' => 'nullable|required_if:has_seating_capacity,true|integer|min:1',
            'is_paid' => 'boolean',
            'is_public' => 'boolean',
            'price' => 'nullable|required_if_accepted:is_paid|numeric|min:0.50|max:100000',
            'public_price' => 'nullable|numeric|min:0.50|max:100000',
            'event_type' => 'required|in:gma,other',
            'format' => 'required|in:physical,virtual',
            'meeting_link' => 'nullable|required_if:format,virtual|url|max:2048',
            'website_link' => 'nullable|required_if:event_type,other|url',
        ]);

        $validated['has_seating_capacity'] = $request->boolean('has_seating_capacity');
        $validated['is_paid'] = $request->boolean('is_paid');
        $validated['is_public'] = $request->boolean('is_public');
        if ($validated['is_paid'] && $validated['is_public'] && ! $request->filled('public_price')) {
            return response()->json([
                'message' => 'The general visitor price is required for paid public events.',
                'errors' => ['public_price' => ['The general visitor price is required for paid public events.']],
            ], 422);
        }
        $validated['price'] = $validated['is_paid']
            ? (int) round(((float) $request->input('price')) * 100)
            : null;
        $validated['public_price'] = ($validated['is_paid'] && $validated['is_public'])
            ? (int) round(((float) $request->input('public_price')) * 100)
            : null;
        if (($validated['format'] ?? 'physical') !== 'virtual') {
            $validated['meeting_link'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')
                ->store('events', 'public');
        }

        $event->update($validated);

        return response()->json([
            'message' => 'Event updated successfully.',
            'event' => $this->formatEvent($event->fresh()),
        ]);
    }

    public function destroy(Event $event)
    {
        if ($event->user_id === auth()->id()) {
            return response()->json([
                'message' => 'You cannot delete your own events.',
            ], 403);
        }

        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Event deleted successfully.']);
        }

        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }

    private function formatEvent(Event $event): array
    {
        $registeredCount = $event->registered_count ?? $event->registeredCount();
        $attendeesList = $event->relationLoaded('attendees')
            ? $event->attendees->filter(fn ($a) => $a->status === 'registered')->map(fn ($a) => [
                'name' => $a->user->name ?? 'Member',
                'email' => $a->user->email ?? '',
                'registered_at' => $a->registered_at?->format('Y-m-d H:i:s') ?? $a->created_at->format('Y-m-d H:i:s'),
                'avatar' => $a->user ? $a->user->avatarUrl() : '',
            ])->values()->all()
            : [];

        return [
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->description,
            'cover_image_url' => $event->cover_image ? asset('storage/'.$event->cover_image) : null,
            'start_date' => $event->start_date->toIso8601String(),
            'start_date_formatted' => $event->start_date->format('M d, Y'),
            'start_time_formatted' => $event->start_date->format('g:i A'),
            'end_date' => $event->end_date?->toIso8601String(),
            'end_date_formatted' => $event->end_date?->format('M d, Y g:i A'),
            'address' => $event->address,
            'hall_name' => $event->hall_name,
            'event_type' => $event->event_type,
            'format' => $event->format ?? 'physical',
            'meeting_link' => $event->meeting_link,
            'website_link' => $event->website_link,
            'has_seating_capacity' => $event->has_seating_capacity,
            'seating_capacity' => $event->seating_capacity,
            'is_paid' => (bool) $event->is_paid,
            'is_public' => (bool) $event->is_public,
            'price' => $event->price,
            'price_dollars' => $event->is_paid && $event->price ? number_format($event->price / 100, 2, '.', '') : '',
            'formatted_price' => $event->formattedPrice(),
            'public_price' => $event->public_price,
            'public_price_dollars' => $event->is_paid && $event->is_public && $event->public_price ? number_format($event->public_price / 100, 2, '.', '') : '',
            'formatted_public_price' => $event->formattedPublicPrice(),
            'registered_count' => $registeredCount,
            'is_full' => $registeredCount > 0 && $event->has_seating_capacity && $event->seating_capacity && $registeredCount >= $event->seating_capacity,
            'day' => $event->start_date->format('d'),
            'month' => $event->start_date->format('M'),
            'user_id' => $event->user_id,
            'attendees' => $attendeesList,
        ];
    }
}
