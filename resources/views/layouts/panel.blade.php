@php($u=auth()->user())@php($p=$u->hasRole('admin')?'admin':($u->hasRole('organizer')?'organizer':'participant'))
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Tableau de bord') · MonEvenement</title>
<link rel="stylesheet" href="{{ asset('css/monevenement.css') }}"></head><body>
<div class="shell"><aside class="side"><div class="brand">MonEvenement</div>
<a href="{{ route($p.'.dashboard') }}">Tableau de bord</a>
@if($p==='admin')<a href="{{ route('admin.users') }}">Utilisateurs</a><a href="{{ route('admin.venues') }}">Lieux</a><a href="{{ route('admin.categories') }}">Catégories</a>@endif
@if($p!=='participant')<a href="{{ route($p.'.events.index') }}">Événements</a><a href="{{ route($p.'.registrations') }}">Inscriptions</a>@else<a href="{{ route('participant.registrations') }}">Mes inscriptions</a>@endif
<a href="{{ route('events.index') }}">Catalogue public</a><a href="{{ route('profile.edit') }}">Mon profil</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn alt sm">Déconnexion</button></form></aside>
<main class="main">@include('partials.flash')@yield('content')</main></div></body></html>
