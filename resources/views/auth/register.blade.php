@extends('layouts.site')
@section('content')<div class="wrap"><form class="card auth" method="POST" action="{{ route('register') }}">@csrf<h1>Créer un compte</h1>@include('partials.flash')
<label>Nom complet</label><input name="name" value="{{ old('name') }}" required>
<label>Adresse e-mail</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Téléphone (facultatif)</label><input name="phone" value="{{ old('phone') }}">
<label>Mot de passe (10 caractères minimum)</label><input type="password" name="password" required>
<label>Confirmation</label><input type="password" name="password_confirmation" required>
<label style="font-weight:400"><input type="checkbox" name="terms" value="1" style="width:auto"> J’accepte les conditions d’utilisation</label>
<p><button class="btn">Créer mon compte</button></p></form></div>@endsection
