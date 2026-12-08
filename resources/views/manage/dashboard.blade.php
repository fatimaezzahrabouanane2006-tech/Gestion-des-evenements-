@extends('layouts.panel')
@section('content')<h1>Tableau de bord</h1>
<div class="stats">@foreach($stats as $k=>$v)<div class="card stat"><b>{{ $v }}</b><span>{{ $k }}</span></div>@endforeach</div>
<div class="row"><div class="card"><h3>Évolution des inscriptions</h3><canvas id="c1"></canvas></div><div class="card"><h3>Événements par catégorie</h3><canvas id="c2"></canvas></div></div>
<h3 style="margin-top:1.5rem">Dernières inscriptions</h3><div class="scroll"><table><tr><th>Participant</th><th>Événement</th><th>Statut</th></tr>
@foreach($latest as $r)<tr><td>{{ $r->user->name }}</td><td>{{ $r->event->title }}</td><td><span class="tag {{ $r->status }}">{{ $r->status }}</span></td></tr>@endforeach</table></div>
<script src="{{ asset('js/charts.js') }}"></script>
<script>
drawLine('c1',@json($byDay->keys()),@json($byDay->values()));
drawDonut('c2',@json($byCat->pluck('name')->values()),@json($byCat->pluck('events_count')->values()));
</script>@endsection
