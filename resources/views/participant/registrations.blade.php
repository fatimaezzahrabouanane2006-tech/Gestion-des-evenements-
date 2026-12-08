@extends('layouts.panel')
@section('content')<h1>Mes inscriptions</h1><div class="scroll"><table><tr><th>Événement</th><th>Date</th><th>Statut</th><th>Code du billet</th><th></th></tr>
@foreach($regs as $r)<tr><td><a href="{{ route('events.show',$r->event) }}">{{ $r->event->title }}</a></td><td>{{ $r->event->start_date->format('d/m/Y') }}</td><td><span class="tag {{ $r->status }}">{{ $r->status }}</span></td>
<td>@if($r->status==='validated')<code style="font-size:.72rem;word-break:break-all">{{ $r->qr_code_token }}</code>@endif</td>
<td>@if(in_array($r->status,['pending','validated']))<form method="POST" action="{{ route('participant.cancel',$r) }}" onsubmit="return confirm('Annuler ?')">@csrf @method('DELETE')<button class="btn sm danger">Annuler</button></form>@endif</td></tr>@endforeach</table></div>{{ $regs->links() }}@endsection
