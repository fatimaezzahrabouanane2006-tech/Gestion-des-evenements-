<?php
namespace App\Http\Controllers;
use App\Models\{Event, Registration};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Gate};
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $error = DB::transaction(function () use ($event) {
            $e = Event::lockForUpdate()->findOrFail($event->id);
            if ($e->status !== 'published') return 'Cet événement n’est pas ouvert.';
            if ($e->registration_deadline->isPast()) return 'La date limite d’inscription est dépassée.';
            if ($e->remaining() < 1) return 'Événement complet.';
            if (Registration::where('user_id', auth()->id())->where('event_id', $e->id)->exists()) return 'Vous êtes déjà inscrit.';
            Registration::create(['user_id' => auth()->id(), 'event_id' => $e->id, 'registration_date' => now()]);
        });
        return $error ? back()->withErrors(['register' => $error]) : redirect()->route('participant.registrations')->with('ok', 'Inscription envoyée, en attente de validation.');
    }

    public function mine()
    {
        return view('participant.registrations', ['regs' => Registration::where('user_id', auth()->id())->with('event.venue')->latest()->paginate(10)]);
    }

    public function cancel(Registration $registration)
    {
        abort_unless($registration->user_id === auth()->id(), 403);
        abort_if($registration->event->start_date->isPast(), 422, 'Annulation impossible.');
        $registration->update(['status' => 'cancelled']);
        return back()->with('ok', 'Inscription annulée.');
    }

    public function index(Request $r)
    {
        $u = auth()->user();
        $q = Registration::with(['user', 'event'])
            ->when(!$u->hasRole('admin'), fn ($x) => $x->whereHas('event', fn ($y) => $y->where('organizer_id', $u->id)))
            ->when($r->status, fn ($x, $v) => $x->where('status', $v))
            ->when($r->q, fn ($x, $v) => $x->whereHas('user', fn ($y) => $y->where('name', 'like', "%$v%")));
        return view('manage.registrations', ['regs' => $q->latest()->paginate(12)->withQueryString()]);
    }

    public function export()
    {
        $u = auth()->user();
        $rows = Registration::with(['user', 'event'])
            ->when($u->role !== 'admin', fn ($x) => $x->whereHas('event', fn ($y) => $y->where('organizer_id', $u->id)))->latest()->get();
        $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v;
        return response()->streamDownload(function () use ($rows, $safe) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['Participant', 'E-mail', 'Événement', 'Date', 'Statut'], ';');
            foreach ($rows as $x) fputcsv($o, [$safe($x->user->name), $x->user->email, $safe($x->event->title), $x->registration_date, $x->status], ';');
            fclose($o);
        }, 'inscriptions.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function decide(Registration $registration, string $action)
    {
        Gate::authorize('update', $registration->event);
        $registration->update($action === 'validate'
            ? ['status' => 'validated', 'qr_code_token' => $registration->qr_code_token ?? Str::random(48)]
            : ['status' => 'refused', 'qr_code_token' => null]);
        return back()->with('ok', 'Inscription mise à jour.');
    }
}
