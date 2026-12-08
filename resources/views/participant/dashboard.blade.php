@extends('layouts.panel')
@section('content')<h1>Mon espace</h1><div class="stats"><div class="card stat"><b>{{ $total }}</b><span>Inscriptions</span></div><div class="card stat"><b>{{ $validated }}</b><span>Validées</span></div><div class="card stat"><b>{{ $pending }}</b><span>En attente</span></div></div>
<h3>Événements à venir</h3><div class="grid">@forelse($upcoming as $r)@php($event=$r->event)@include('partials.event-card')@empty<p>Aucun événement à venir. <a href="{{ route('events.index') }}">Découvrir le catalogue</a></p>@endforelse</div>@endsection
