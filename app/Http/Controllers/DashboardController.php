<?php
namespace App\Http\Controllers;
use App\Models\{Event, Registration, User, Venue, Category};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function redirect()
    {
        $u = auth()->user();
        abort_unless($u->is_active, 403);
        return redirect()->route(($u->hasRole('admin') ? 'admin' : ($u->hasRole('organizer') ? 'organizer' : 'participant')).'.dashboard');
    }

    public function manage()
    {
        $u = auth()->user();
        $admin = $u->hasRole('admin');
        $events = $admin ? Event::query() : Event::where('organizer_id', $u->id);
        $regs = Registration::whereIn('event_id', (clone $events)->select('id'));
        $stats = [
            'Événements' => (clone $events)->count(),
            'Publiés' => (clone $events)->where('status', 'published')->count(),
            'Inscriptions' => (clone $regs)->count(),
            'En attente' => (clone $regs)->where('status', 'pending')->count(),
            'Participants confirmés' => (clone $regs)->where('status', 'validated')->count(),
            'Présences' => DB::table('attendances')->where('status', 'present')->whereIn('registration_id', (clone $regs)->select('id'))->count(),
        ];
        if ($admin) $stats += ['Utilisateurs' => User::count(), 'Lieux' => Venue::count()];
        $byCat = Category::withCount(['events' => fn ($q) => $admin ? $q : $q->where('organizer_id', $u->id)])->get()->where('events_count', '>', 0);
        $byDay = (clone $regs)->selectRaw('date(registration_date) d, count(*) c')->groupBy('d')->orderBy('d')->limit(30)->pluck('c', 'd');
        return view('manage.dashboard', [
            'stats' => $stats, 'byCat' => $byCat, 'byDay' => $byDay,
            'latest' => (clone $regs)->with(['user', 'event'])->latest()->take(6)->get(),
        ]);
    }

    public function participant()
    {
        $r = Registration::where('user_id', auth()->id());
        return view('participant.dashboard', [
            'total' => (clone $r)->count(),
            'validated' => (clone $r)->where('status', 'validated')->count(),
            'pending' => (clone $r)->where('status', 'pending')->count(),
            'upcoming' => (clone $r)->whereIn('status', ['pending', 'validated'])->whereHas('event', fn ($q) => $q->whereDate('start_date', '>=', today()))->with('event.venue')->get(),
        ]);
    }
}
