@extends('layouts.site')
@section('content')
<section class="hero"><div class="wrap"><h1>Organisez. Participez. Réussissez.</h1>
<p>La plateforme de gestion des conférences, forums, formations, séminaires et ateliers des établissements universitaires et des entreprises.</p>
<form class="search" action="{{ route('events.index') }}"><input name="q" placeholder="Rechercher un événement"><button class="btn alt">Rechercher</button></form></div></section>
<div class="wrap"><h2 style="margin-top:2rem">Événements à venir</h2>
<div class="grid">@forelse($upcoming as $event)@include('partials.event-card')@empty<p>Aucun événement à venir.</p>@endforelse</div>
<h2>Catégories</h2><div class="grid">@foreach($categories as $c)<a class="card" href="{{ route('events.index',['category'=>$c->id]) }}"><h3>{{ $c->name }}</h3><span style="color:var(--muted)">{{ $c->events_count }} événement(s)</span></a>@endforeach</div></div>
@endsection
