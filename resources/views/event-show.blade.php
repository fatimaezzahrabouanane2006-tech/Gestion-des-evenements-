@extends('layouts.site')
@section('content')<div class="wrap" style="padding-top:2rem;max-width:820px">@include('partials.flash')
<span class="tag {{ $event->status }}">{{ $event->category->name }}</span><h1>{{ $event->title }}</h1>
<div class="card"><p>{!! nl2br(e($event->description)) !!}</p>
<p><b>Date :</b> {{ $event->start_date->translatedFormat('d F Y') }}, {{ substr($event->start_time,0,5) }} – {{ substr($event->end_time,0,5) }}<br>
<b>Lieu :</b> {{ $event->venue->name }}, {{ $event->venue->address }}, {{ $event->venue->city }}<br>
<b>Organisateur :</b> {{ $event->organizer->name }}<br><b>Capacité :</b> {{ $event->capacity }} · <b>Places restantes :</b> {{ $event->remaining() }}<br>
<b>Inscriptions jusqu’au :</b> {{ $event->registration_deadline->translatedFormat('d F Y') }}</p>
@guest<a class="btn" href="{{ route('login') }}">Connectez-vous pour vous inscrire</a>
@else @if(auth()->user()->hasRole('participant'))@if($event->isOpen())<form method="POST" action="{{ route('participant.register',$event) }}">@csrf<button class="btn">S’inscrire à cet événement</button></form>@else<span class="tag cancelled">Inscriptions fermées</span>@endif @endif @endguest</div></div>@endsection
