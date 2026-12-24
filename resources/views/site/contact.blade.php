<x-site-layout :title="label('contact')" :alternates="App\Support\Schema::alternates('contact')" :schema="App\Support\Schema::business()">
    <div class="page wrap">
        <h1>{{ label('contact') }}</h1>
        @if (setting('place_image'))<img class="place-photo" src="{{ media(setting('place_image')) }}" alt="">@endif
        <div @class(['split' => setting('form_enabled', true)])>
            <div>
                @include('site.partials.reach')
                @include('site.partials.map')
                @include('site.partials.areas')
                <h2>{{ label('hours.title') }}</h2>
                @include('site.partials.hours')
            </div>
            @if (setting('form_enabled', true))
            <div id="form" class="panel">
                <h2>{{ label('message.title') }}</h2>
                @if (session('sent'))
                    <p class="success" role="status">{{ label('message.sent') }}</p>
                @else
                    <p>{{ label('message.intro') }}</p>
                    @if ($errors->any())<p class="error" role="alert">{{ label('form.errors') }}</p>@endif
                    <form method="post" action="{{ lroute('contact.store') }}">
                        @csrf
                        @include('site.partials.field', ['name' => 'name', 'required' => true, 'autocomplete' => 'name'])
                        @include('site.partials.field', ['name' => 'phone', 'type' => 'tel', 'autocomplete' => 'tel'])
                        @include('site.partials.field', ['name' => 'email', 'type' => 'email', 'autocomplete' => 'email'])
                        @include('site.partials.field', ['name' => 'body', 'rows' => 5, 'required' => true])
                        @include('site.partials.consent')
                        <button class="button">{{ label('message.send') }}</button>
                    </form>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-site-layout>
