@extends('layouts.panel')
@php($p=auth()->user()->hasRole('admin')?'admin':'organizer')
@section('content')<div style="display:flex;justify-content:space-between;align-items:center"><h1>Événements</h1><a class="btn" href="{{ route($p.'.events.create') }}">Créer un événement</a></div>
<form class="search"><input name="q" value="{{ request('q') }}" placeholder="Rechercher"><button class="btn ghost">Rechercher</button></form>
<div class="scroll"><table><tr><th>Titre</th><th>Date</th><th>Lieu</th><th>Inscrits</th><th>Statut</th><th></th></tr>
@foreach($events as $e)<tr><td>{{ $e->title }}</td><td>{{ $e->start_date->format('d/m/Y') }}</td><td>{{ $e->venue->name }}</td><td>{{ $e->registrations_count }}/{{ $e->capacity }}</td><td><span class="tag {{ $e->status }}">{{ $e->status }}</span></td>
<td style="white-space:nowrap"><a class="btn sm ghost" href="{{ route($p.'.attendances',$e) }}">Présences</a> <a class="btn sm ghost" href="{{ route($p.'.events.edit',$e) }}">Modifier</a>
<form method="POST" action="{{ route($p.'.events.destroy',$e) }}" style="display:inline" onsubmit="return confirm('Supprimer cet événement ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td></tr>@endforeach</table></div>{{ $events->links() }}@endsection
