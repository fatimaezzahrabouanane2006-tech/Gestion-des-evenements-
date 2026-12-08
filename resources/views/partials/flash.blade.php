@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
