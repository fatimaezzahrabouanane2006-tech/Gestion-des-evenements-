@extends('layouts.panel')
@section('content')<h1>Utilisateurs</h1><form class="search"><input name="q" value="{{ request('q') }}" placeholder="Nom ou e-mail"><button class="btn ghost">Rechercher</button></form>
<div class="scroll"><table><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th></th></tr>
@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td>
<td><select name="role" form="f{{ $u->id }}">@foreach(['admin','organizer','participant'] as $r)<option @selected($u->hasRole($r))>{{ $r }}</option>@endforeach</select></td>
<td><select name="is_active" form="f{{ $u->id }}"><option value="1" @selected($u->is_active)>Actif</option><option value="0" @selected(!$u->is_active)>Inactif</option></select></td>
<td><form id="f{{ $u->id }}" method="POST" action="{{ route('admin.users.update',$u) }}">@csrf @method('PATCH')<button class="btn sm">Enregistrer</button></form></td></tr>@endforeach</table></div>{{ $users->links() }}@endsection
