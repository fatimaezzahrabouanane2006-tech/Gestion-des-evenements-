<?php
namespace App\Http\Controllers;
use App\Models\{Event, Category};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'upcoming' => Event::published()->with(['venue','category'])->whereDate('start_date', '>=', today())->orderBy('start_date')->take(6)->get(),
            'categories' => Category::withCount('events')->get(),
        ]);
    }

    public function events(Request $r)
    {
        $q = Event::published()->with(['venue','category'])->withCount('registrations');
        $q->when($r->q, fn ($x, $v) => $x->where('title', 'like', "%$v%"))
          ->when($r->category, fn ($x, $v) => $x->where('category_id', $v))
          ->when($r->date, fn ($x, $v) => $x->whereDate('start_date', $v))
          ->when($r->city, fn ($x, $v) => $x->whereHas('venue', fn ($y) => $y->where('city', 'like', "%$v%")))
          ->when($r->available, fn ($x) => $x->whereRaw("capacity > (select count(*) from registrations where registrations.event_id = events.id and status in ('pending','validated'))"));
        $r->sort === 'popular' ? $q->orderByDesc('registrations_count') : $q->orderBy('start_date');
        return view('events', ['events' => $q->paginate(9)->withQueryString(), 'categories' => Category::all()]);
    }

    public function show(Event $event)
    {
        abort_unless($event->status === 'published' || optional(auth()->user())->can('update', $event), 404);
        return view('event-show', ['event' => $event->load(['venue','category','organizer'])]);
    }
}
