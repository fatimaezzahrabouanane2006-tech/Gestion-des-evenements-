@extends('layouts.panel')
@section('content')<h1>Mon profil</h1><form class="card" method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
<div class="row"><div><label>Nom</label><input name="name" value="{{ old('name',auth()->user()->name) }}" required></div>
<div><label>E-mail</label><input type="email" name="email" value="{{ old('email',auth()->user()->email) }}" required></div>
<div><label>Téléphone</label><input name="phone" value="{{ old('phone',auth()->user()->phone) }}"></div></div>
<h3 style="margin-top:1.2rem">Changer le mot de passe</h3><div class="row"><div><label>Actuel</label><input type="password" name="current_password"></div>
<div><label>Nouveau</label><input type="password" name="password"></div><div><label>Confirmation</label><input type="password" name="password_confirmation"></div></div>
<p><button class="btn">Enregistrer</button></p></form>@endsection
