<x-site-layout :title="$page->t('title')" :alternates="App\Support\Schema::alternates('pages.show', $page)">
    <article class="page wrap narrow">
        <h1>{{ $page->t('title') }}</h1>
        <div class="prose">{{ markdown($page->t('body')) }}</div>
    </article>
</x-site-layout>
