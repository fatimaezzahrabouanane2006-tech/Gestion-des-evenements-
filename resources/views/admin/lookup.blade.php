@extends('layouts.panel')
@section('content')<h1>{{ $title }}</h1>
<form class="card row" method="POST" action="{{ route('admin.'.$key.'.store') }}">@csrf @foreach($fields as $f=>$l)<div><label>{{ $l }}</label><input name="{{ $f }}" {{ $f=='capacity'?'type=number min=1':'' }}></div>@endforeach<div style="align-self:end"><button class="btn">Ajouter</button></div></form>
<div class="scroll" style="margin-top:1rem"><table><tr>@foreach($fields as $l)<th>{{ $l }}</th>@endforeach<th>Événements</th><th></th></tr>
@foreach($items as $i)<tr>@foreach($fields as $f=>$l)<td>{{ $i->$f }}</td>@endforeach<td>{{ $i->events_count }}</td><td><form method="POST" action="{{ route('admin.'.$key.'.destroy',$i->id) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="btn sm danger">Supprimer</button></form></td></tr>@endforeach</table></div>@endsection
