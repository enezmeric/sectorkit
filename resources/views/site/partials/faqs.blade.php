<div class="faqs">
    @foreach ($faqs as $faq)
        <details name="faq">
            <summary>{{ $faq->t('question') }}</summary>
            <div class="prose">{{ markdown($faq->t('answer')) }}</div>
        </details>
    @endforeach
</div>
