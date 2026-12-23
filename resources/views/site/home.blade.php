{{-- The owner chooses the order in the panel. A pack can replace this page or any partial it uses. --}}
<x-site-layout :alternates="App\Support\Schema::alternates('home')" :schema="App\Support\Schema::business()">
    @include(sector()->view('partials.hero'))

    @foreach ($sections as $section)
        @switch($section)
            @case('next')
                @include(sector()->view('partials.next'))
                @break

            @case('services')
                @if ($services->isNotEmpty())
                    <section class="section wrap">
                        <div class="section-head"><h2>{{ label('services') }}</h2><p>{{ label('services_intro') }}</p></div>
                        @include(sector()->view('partials.service-list'))
                    </section>
                @endif
                @break

            @case('team')
                @if ($team->isNotEmpty())
                    <section class="section wash">
                        <div class="wrap">
                            <div class="section-head"><h2>{{ label('team') }}</h2><p>{{ label('team_intro') }}</p></div>
                            <div class="members">@foreach ($team as $member) @include(sector()->view('partials.member')) @endforeach</div>
                        </div>
                    </section>
                @endif
                @break

            @case('place')
                @include(sector()->view('partials.place'))
                @break

            @case('posts')
                @if ($posts->isNotEmpty())
                    <section class="section wrap">
                        <div class="section-head is-row"><h2>{{ label('posts') }}</h2><a href="{{ lroute('posts.index') }}">{{ label('all_posts') }}</a></div>
                        @include('site.partials.post-list')
                    </section>
                @endif
                @break

            @case('faqs')
                @if ($faqs->isNotEmpty())
                    <section class="section wash">
                        <div class="wrap split is-even"><h2>{{ label('faq') }}</h2>@include('site.partials.faqs')</div>
                    </section>
                @endif
                @break

            @case('closing')
                @include(sector()->view('partials.closing'))
                @break
        @endswitch
    @endforeach
</x-site-layout>
