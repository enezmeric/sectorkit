<x-site-layout :title="label('appointment.title')" :alternates="App\Support\Schema::alternates('appointment')">
    <div class="page wrap booking">
        <h1>{{ label('appointment.title') }}</h1>
        <p class="lead">{{ label('appointment.intro') }}</p>
        @if ($errors->any())<p class="error" role="alert">{{ label('form.errors') }}</p>@endif

        @if ($team->count() > 1)
            <nav class="who" aria-label="{{ label('appointment.who') }}">
                <h2>{{ label('appointment.who') }}</h2>
                <div class="choices">
                    @foreach ($team as $person)
                        <a href="{{ lroute('appointment', array_filter(['with' => $person->id, 'service' => $selectedService])) }}" @if ($person->is($member)) aria-current="true" @endif>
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
                <div class="fields">
                    <div class="field">
                        <label for="service_id">{{ label('fields.service_id') }}</label>
                        <select id="service_id" name="service_id">
                            <option value="">{{ label('appointment.any_service') }}</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected($selectedService === $service->id)>{{ $service->t('title') }}</option>
                            @endforeach
                        </select>
                    </div>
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
