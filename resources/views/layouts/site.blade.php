<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','MonEvenement')</title>
<link rel="stylesheet" href="{{ asset('css/monevenement.css') }}"></head><body>
<header class="top"><div class="wrap"><a class="brand" href="{{ route('home') }}">MonEvenement</a>
<a href="{{ route('home') }}">Accueil</a><a href="{{ route('events.index') }}">Événements</a>
@auth<a class="btn sm" href="{{ route('dashboard') }}">Mon espace</a>@else<a href="{{ route('login') }}">Connexion</a><a class="btn alt sm" href="{{ route('register') }}">Créer un compte</a>@endauth
</div></header>
@yield('content')
<footer class="foot">© {{ date('Y') }} MonEvenement · ENSAJ, El Jadida</footer></body></html>
