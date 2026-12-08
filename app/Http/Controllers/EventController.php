<?php
namespace App\Http\Controllers;
use App\Models\{Event, Venue, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate, Storage};

class EventController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:160', 'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id', 'venue_id' => 'required|exists:venues,id',
            'start_date' => 'required|date', 'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'registration_deadline' => 'required|date|before_or_equal:start_date',
            'capacity' => 'required|integer|min:1', 'status' => 'required|in:draft,published,cancelled',
        ];
    }

    private function scoped()
    {
        return auth()->user()->hasRole('admin') ? Event::query() : Event::where('organizer_id', auth()->id());
    }

    private function save(Request $r, Event $e)
    {
        $d = $r->validate($this->rules());
        abort_if($d['capacity'] > Venue::findOrFail($d['venue_id'])->capacity, 422, 'La capacité dépasse celle du lieu.');
        if ($r->hasFile('image')) {
            if ($e->image) Storage::disk('public')->delete($e->image);
            $d['image'] = $r->file('image')->store('events', 'public');
        } else unset($d['image']);
        if (!$e->exists) $d['organizer_id'] = auth()->id();
        $e->fill($d)->save();
        return redirect(route((auth()->user()->hasRole('admin') ? 'admin' : 'organizer').'.events.index'))->with('ok', 'Événement enregistré.');
    }

    public function index(Request $r)
    {
        $events = $this->scoped()->with(['venue', 'category'])->withCount('registrations')
            ->when($r->q, fn ($q, $v) => $q->where('title', 'like', "%$v%"))->latest()->paginate(10)->withQueryString();
        return view('manage.events', compact('events'));
    }

    public function create() { return view('manage.event-form', ['event' => new Event, 'venues' => Venue::all(), 'categories' => Category::all()]); }
    public function store(Request $r) { return $this->save($r, new Event); }
    public function edit(Event $event) { Gate::authorize('update', $event); return view('manage.event-form', ['event' => $event, 'venues' => Venue::all(), 'categories' => Category::all()]); }
    public function update(Request $r, Event $event) { Gate::authorize('update', $event); return $this->save($r, $event); }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);
        $event->delete();
        return back()->with('ok', 'Événement supprimé.');
    }
}
