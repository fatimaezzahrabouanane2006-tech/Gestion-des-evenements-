<div class="card ev">
  <div class="img">@if($event->image_url)<img src="{{ $event->image_url }}" alt="">@endif</div>
  <div class="b">
    <span class="tag">{{ $event->category->name }}</span>
    <h3 style="margin-top:.5rem">{{ $event->title }}</h3>
    <div style="color:var(--muted);font-size:.9rem">{{ $event->start_date->translatedFormat('d F Y') }} · {{ substr($event->start_time,0,5) }}<br>{{ $event->venue->name }}, {{ $event->venue->city }}<br>{{ $event->remaining() }} places disponibles</div>
    <p><a class="btn sm" href="{{ route('events.show',$event) }}">Découvrir</a></p>
  </div>
</div>
