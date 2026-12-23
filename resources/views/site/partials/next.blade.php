{{-- The first free times, one column per day. --}}
@if ($nextTimes)
    <section class="wrap next-section">
        <div class="next is-wide">
            <h2>{{ label('appointment.next') }}</h2>
            @include('site.partials.times', ['days' => $nextTimes])
            <a class="button" href="{{ lroute('appointment') }}">{{ label('appointment.more') }}</a>
        </div>
    </section>
@endif
