@if ($areas = App\Support\Place::areas())
    <div class="areas">
        <h2>{{ label('areas.title') }}</h2>
        <ul>@foreach ($areas as $area)<li>{{ $area }}</li>@endforeach</ul>
    </div>
@endif
