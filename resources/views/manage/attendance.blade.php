@extends('layouts.panel')
@php($p=auth()->user()->hasRole('admin')?'admin':'organizer')
@section('content')<h1>Présences · {{ $event->title }}</h1>
<form class="search" method="POST" action="{{ route($p.'.attendances.scan',$event) }}">@csrf<input name="token" placeholder="Code du billet (scan QR)" autofocus><button class="btn">Pointer</button><a class="btn alt" target="_blank" href="{{ route($p.'.attendances.pdf',$event) }}">Liste imprimable (PDF)</a></form>
<div class="scroll"><table><tr><th>Participant</th><th>E-mail</th><th>Présence</th><th></th></tr>
@foreach($regs as $r)<tr><td>{{ $r->user->name }}</td><td>{{ $r->user->email }}</td><td>@if($r->attendance)<span class="tag {{ $r->attendance->status }}">{{ $r->attendance->status }}</span>@else — @endif</td>
<td>@foreach(['present'=>'Présent','absent'=>'Absent'] as $s=>$l)<form method="POST" style="display:inline" action="{{ route($p.'.attendances.mark',$r) }}">@csrf<input type="hidden" name="status" value="{{ $s }}"><button class="btn sm ghost">{{ $l }}</button></form> @endforeach</td></tr>@endforeach</table></div>@endsection
