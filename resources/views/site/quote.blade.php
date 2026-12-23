<x-site-layout :title="label('quote.title')" :alternates="App\Support\Schema::alternates('quote')">
    <div class="page wrap booking">
        <h1>{{ label('quote.title') }}</h1>
        <p class="lead">{{ label('quote.intro') }}</p>
        <div id="form">
            @if (session('sent'))
                <p class="success panel" role="status">{{ label('quote.sent') }}</p>
            @else
                @if ($errors->any())<p class="error" role="alert">{{ label('form.errors') }}</p>@endif
                <form method="post" action="{{ lroute('quote.store') }}">
                    @csrf
                    @if ($services->isNotEmpty())
                        <fieldset class="field">
                            <legend>{{ label('quote.what') }}</legend>
                            <div class="options">
                                @foreach ([...$services, null] as $service)
                                    <label><input type="radio" name="service_id" value="{{ $service?->id }}" @checked($chosen === (int) $service?->id)> <span>{{ $service ? $service->t('title') : label('quote.any_service') }}</span></label>
                                @endforeach
                            </div>
                            @error('service_id')<p class="error">{{ $message }}</p>@enderror
                        </fieldset>
                    @endif

                    @if ($questions->isNotEmpty())
                        <h2>{{ label('quote.about') }}</h2>
                        <div class="fields is-questions">@foreach ($questions as $question) @include('site.partials.question') @endforeach</div>
                    @endif

                    <h2>{{ label('appointment.details') }}</h2>
                    <div class="fields">
                        @include('site.partials.field', ['name' => 'name', 'required' => true, 'autocomplete' => 'name'])
                        @include('site.partials.field', ['name' => 'phone', 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel'])
                        @include('site.partials.field', ['name' => 'email', 'type' => 'email', 'autocomplete' => 'email', 'hint' => label('quote.email_hint')])
                    </div>
                    @include('site.partials.field', ['name' => 'note', 'rows' => 4, 'hint' => label('quote.note_hint')])
                    @include('site.partials.consent')
                    <button class="button">{{ label('quote.send') }}</button>
                </form>
            @endif
        </div>
    </div>
</x-site-layout>
