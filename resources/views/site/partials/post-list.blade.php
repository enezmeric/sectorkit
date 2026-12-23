<ul class="posts">
    @foreach ($posts as $post)
        <li>
            <a href="{{ lroute('posts.show', $post->t('slug')) }}">
                @if ($post->image)<img src="{{ media($post->image) }}" alt="" loading="lazy">@endif
                <h3>{{ $post->t('title') }}</h3>
                <p>{{ $post->t('summary') }}</p>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->isoFormat('D MMMM YYYY') }}</time>
            </a>
        </li>
    @endforeach
</ul>
