@extends('layouts.site')
@section('content')<div class="wrap"><h1 style="margin-top:2rem">Catalogue des événements</h1>
<form class="card row" method="GET"><input name="q" value="{{ request('q') }}" placeholder="Titre">
<select name="category"><option value="">Toutes catégories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->name }}</option>@endforeach</select>
<input type="date" name="date" value="{{ request('date') }}"><input name="city" value="{{ request('city') }}" placeholder="Ville">
<select name="sort"><option value="">Par date</option><option value="popular" @selected(request('sort')=='popular')>Par popularité</option></select>
<label style="margin:0"><input type="checkbox" name="available" value="1" style="width:auto" @checked(request('available'))> Places disponibles</label><button class="btn">Filtrer</button></form>
<div class="grid">@forelse($events as $event)@include('partials.event-card')@empty<p>Aucun résultat.</p>@endforelse</div>{{ $events->links() }}</div>@endsection
