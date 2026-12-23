<x-site-layout :title="$post->t('title')" :description="$post->t('summary')" :alternates="App\Support\Schema::alternates('posts.show', $post)" :schema="App\Support\Schema::article($post)" :image="media($post->image)">
    <article class="page wrap narrow">
        <h1>{{ $post->t('title') }}</h1>
        <p class="lead">{{ $post->t('summary') }}</p>
        <p class="muted"><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->isoFormat('D MMMM YYYY') }}</time></p>
        @if ($post->image)<img class="cover" src="{{ media($post->image) }}" alt="">@endif
        <div class="prose">{{ markdown($post->t('body')) }}</div>
        <p><a href="{{ lroute('posts.index') }}">{{ label('all_posts') }}</a></p>
    </article>
</x-site-layout>
