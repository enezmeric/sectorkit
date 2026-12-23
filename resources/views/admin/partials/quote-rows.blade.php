<ul class="rows">
    @foreach ($quotes as $quote)
        <li>
            <a href="{{ route('admin.quotes.show', $quote) }}">
                <span class="when"><strong>{{ $quote->created_at->isoFormat('D MMM') }}</strong> <span>{{ $quote->created_at->format('H:i') }}</span></span>
                <span class="what"><strong>{{ $quote->name }}</strong> <span>{{ Str::limit(collect([$quote->service?->t('title'), ...array_column($quote->facts(), 'answer')])->reject(fn ($text) => blank($text) || is_numeric($text))->join(', '), 90) }}</span></span>
                <span class="state is-{{ $quote->status }}">{{ $quote->status === 'new' ? __('admin.quote_status.new') : collect([__("admin.quote_status.{$quote->status}"), $quote->price])->filter()->join(', ') }}</span>
            </a>
        </li>
    @endforeach
</ul>
