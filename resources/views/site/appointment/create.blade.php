<x-site-layout :title="label('appointment.title')" :alternates="App\Support\Schema::alternates('appointment')">
    <div class="page wrap booking">
        <h1>{{ label('appointment.title') }}</h1>
        <p class="lead">{{ label('appointment.intro') }}</p>
        @if ($errors->any())<p class="error" role="alert">{{ label('form.errors') }}</p>@endif

        @if ($mostGuests)
            @error('guests')<p class="error">{{ $message }}</p>@enderror
            <nav class="who" aria-label="{{ label('appointment.how_many') }}">
                <h2>{{ label('appointment.how_many') }}</h2>
                <div class="choices is-small">
                    @for ($count = 1; $count <= $mostGuests; $count++)
                        <a href="{{ lroute('appointment', array_filter(['guests' => $count, 'with' => $member?->id, 'time' => $selectedTime])) }}" @if ($count === $guests) aria-current="true" @endif><strong>{{ $count }}</strong></a>
                    @endfor
                </div>
                <p class="hint">{{ label('appointment.more_guests') }}</p>
            </nav>
        @endif

        @if ($services->isNotEmpty())
            <nav class="who" aria-label="{{ label('appointment.what') }}">
                <h2>{{ label('appointment.what') }}</h2>
                <div class="choices">
                    @foreach ([...$services, null] as $option)
                        <a href="{{ lroute('appointment', array_filter(['service' => $option?->id, 'with' => $member?->id, 'time' => $selectedTime])) }}" @if ($option?->id === $service?->id) aria-current="true" @endif>
                            <strong>{{ $option ? $option->t('title') : label('appointment.any_service') }}</strong>
                            @if ($option && ($option->duration || $option->t('price')))
                                <span>{{ collect([$option->duration ? label('minutes', ['count' => $option->duration]) : null, $option->t('price')])->filter()->join(', ') }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </nav>
        @endif

        @if ($canChoose)
            @error('service_id')<p class="error">{{ $message }}</p>@enderror
            <nav class="who" aria-label="{{ label('appointment.who') }}">
                <h2>{{ label('appointment.who') }}</h2>
                <div class="choices">
                    @foreach ($team as $person)
                        <a href="{{ lroute('appointment', array_filter(['guests' => $guests, 'service' => $service?->id, 'with' => $person->id, 'time' => $selectedTime])) }}" @if ($person->is($member)) aria-current="true" @endif>
                            <strong>{{ $person->name }}</strong> <span>{{ $person->t('title') }}</span>
                        </a>
                    @endforeach
                </div>
            </nav>
        @endif

        @if ($days->isEmpty())
            <p class="panel">{{ label('appointment.none') }} <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone', '')) }}">{{ setting('phone') }}</a></p>
        @else
            <form method="post" action="{{ lroute('appointment.store') }}">
                @csrf
                <input type="hidden" name="team_member_id" value="{{ $member->id }}">
                @if ($guests)<input type="hidden" name="guests" value="{{ $guests }}">@else<input type="hidden" name="service_id" value="{{ $service?->id }}">@endif

                <h2 id="when">{{ label('appointment.when') }}</h2>
                @error('time')<p class="error">{{ $message }}</p>@enderror
                <div class="days" role="radiogroup" aria-labelledby="when">
                    @php $openDay = $days->has(Str::before($selectedTime, ' ')) ? Str::before($selectedTime, ' ') : $days->keys()->first(); @endphp
                    @foreach ($days->take(6) as $date => $times)
                        @include('site.partials.day')
                    @endforeach
                    @if ($days->count() > 6)
                        <details class="later" @if ($days->keys()->search($openDay) >= 6) open @endif>
                            <summary>{{ label('appointment.later') }}</summary>
                            @foreach ($days->skip(6) as $date => $times)
                                @include('site.partials.day')
                            @endforeach
                        </details>
                    @endif
                </div>

                <h2>{{ label('appointment.details') }}</h2>
                @if (setting('booking_question'))
                    @include('site.partials.field', ['name' => 'answer', 'text' => setting('booking_question'), 'required' => setting('booking_question_required', false)])
                @endif
                <div class="fields">
                    @include('site.partials.field', ['name' => 'name', 'required' => true, 'autocomplete' => 'name'])
                    @include('site.partials.field', ['name' => 'phone', 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel'])
                    @include('site.partials.field', ['name' => 'email', 'type' => 'email', 'autocomplete' => 'email'])
                </div>
                @include('site.partials.field', ['name' => 'note', 'rows' => 3, 'hint' => label('appointment.note_hint')])
                @include('site.partials.consent')
                <button class="button">{{ label('appointment.send') }}</button>
            </form>
        @endif
    </div>
</x-site-layout>
