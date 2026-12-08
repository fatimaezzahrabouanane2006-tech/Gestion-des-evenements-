@extends('layouts.site')
@section('content')<div class="wrap"><form class="card auth" method="POST" action="{{ route('login') }}">@csrf<h1>Connexion</h1>@include('partials.flash')
<label>Adresse e-mail</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
<label>Mot de passe</label><input type="password" name="password" required>
<label style="font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Se souvenir de moi</label>
<p><button class="btn">Se connecter</button> <a href="{{ route('register') }}">Créer un compte</a></p></form></div>@endsection
