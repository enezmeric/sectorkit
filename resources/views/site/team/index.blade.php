<x-site-layout :title="label('team')" :alternates="App\Support\Schema::alternates('team.index')">
    <div class="page wrap">
        <div class="section-head"><h1>{{ label('team') }}</h1><p>{{ label('team_intro') }}</p></div>
        @if ($team->isEmpty())<p>{{ label('nothing_yet') }}</p>@endif
        <div class="members">@foreach ($team as $member) @include(sector()->view('partials.member')) @endforeach</div>
    </div>
</x-site-layout>
