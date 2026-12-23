<x-site-layout :title="label('posts')" :alternates="App\Support\Schema::alternates('posts.index')">
    <div class="page wrap">
        <h1>{{ label('posts') }}</h1>
        @if ($posts->isEmpty())<p>{{ label('nothing_yet') }}</p>@endif
        @include('site.partials.post-list')
        @if ($posts->hasPages())
            <nav class="pager">
                @if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}" rel="prev">{{ label('previous') }}</a>@endif
                @if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}" rel="next">{{ label('next') }}</a>@endif
            </nav>
        @endif
    </div>
</x-site-layout>
