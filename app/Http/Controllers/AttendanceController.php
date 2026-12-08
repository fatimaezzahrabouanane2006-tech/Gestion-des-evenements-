<?php
namespace App\Http\Controllers;
use App\Models\{Event, Registration, Attendance};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AttendanceController extends Controller
{
    private function regs(Event $event)
    {
        Gate::authorize('update', $event);
        return $event->registrations()->where('status', 'validated')->with(['user', 'attendance'])->get();
    }

    public function show(Event $event) { return view('manage.attendance', ['event' => $event, 'regs' => $this->regs($event)]); }

    public function mark(Request $r, Registration $registration)
    {
        Gate::authorize('update', $registration->event);
        abort_unless($registration->status === 'validated', 422);
        $s = $r->validate(['status' => 'required|in:present,absent'])['status'];
        Attendance::updateOrCreate(['registration_id' => $registration->id],
            ['status' => $s, 'recorded_by' => auth()->id(), 'check_in_at' => $s === 'present' ? now() : null]);
        return back()->with('ok', 'Présence enregistrée.');
    }

    public function scan(Request $r, Event $event)
    {
        Gate::authorize('update', $event);
        $reg = $event->registrations()->where('status', 'validated')->where('qr_code_token', $r->validate(['token' => 'required|string'])['token'])->first();
        if (!$reg) return back()->withErrors(['token' => 'QR Code invalide.']);
        if (optional($reg->attendance)->status === 'present') return back()->withErrors(['token' => 'Double pointage refusé : '.$reg->user->name.' est déjà présent.']);
        Attendance::updateOrCreate(['registration_id' => $reg->id], ['status' => 'present', 'recorded_by' => auth()->id(), 'check_in_at' => now()]);
        return back()->with('ok', $reg->user->name.' : présence enregistrée.');
    }

    public function pdf(Event $event)
    {
        return view('manage.attendance-pdf', ['event' => $event, 'regs' => $this->regs($event)]);
    }
}
