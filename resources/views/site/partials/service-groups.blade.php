{{-- Services under the headings the owner gave them. Without headings it is one plain list. --}}
@php $groups = App\Models\Service::byCategory($services); @endphp
@foreach ($groups as $category => $group)
    <div class="service-group">
        @if ($category !== '')<h3 class="category">{{ $category }}</h3>@endif
        @include(sector()->view('partials.service-list'), ['services' => $group])
    </div>
@endforeach
