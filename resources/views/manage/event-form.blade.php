@extends('layouts.panel')
@php($p=auth()->user()->hasRole('admin')?'admin':'organizer')
@section('content')<h1>{{ $event->exists?'Modifier':'Créer' }} un événement</h1>
<form class="card" method="POST" enctype="multipart/form-data" action="{{ $event->exists?route($p.'.events.update',$event):route($p.'.events.store') }}">@csrf @if($event->exists)@method('PUT')@endif
<label>Titre</label><input name="title" value="{{ old('title',$event->title) }}" required>
<label>Description</label><textarea name="description" rows="5" required>{{ old('description',$event->description) }}</textarea>
<label>Image</label><input type="file" name="image" accept="image/*">
<div class="row"><div><label>Catégorie</label><select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$event->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div><label>Lieu</label><select name="venue_id">@foreach($venues as $v)<option value="{{ $v->id }}" @selected(old('venue_id',$event->venue_id)==$v->id)>{{ $v->name }} ({{ $v->capacity }})</option>@endforeach</select></div>
<div><label>Date</label><input type="date" name="start_date" value="{{ old('start_date',optional($event->start_date)->format('Y-m-d')) }}" required></div>
<div><label>Heure début</label><input type="time" name="start_time" value="{{ old('start_time',substr($event->start_time??'',0,5)) }}" required></div>
<div><label>Heure fin</label><input type="time" name="end_time" value="{{ old('end_time',substr($event->end_time??'',0,5)) }}" required></div>
<div><label>Date limite d’inscription</label><input type="date" name="registration_deadline" value="{{ old('registration_deadline',optional($event->registration_deadline)->format('Y-m-d')) }}" required></div>
<div><label>Capacité</label><input type="number" min="1" name="capacity" value="{{ old('capacity',$event->capacity) }}" required></div>
<div><label>Statut</label><select name="status">@foreach(['draft'=>'Brouillon','published'=>'Publié','cancelled'=>'Annulé'] as $k=>$l)<option value="{{ $k }}" @selected(old('status',$event->status)==$k)>{{ $l }}</option>@endforeach</select></div></div>
<p><button class="btn">Enregistrer</button></p></form>@endsection
