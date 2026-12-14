@if (session('status'))
    <p class="notice ok">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <div class="notice error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
@endif
