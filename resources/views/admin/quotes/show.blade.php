<x-admin-layout :title="$quote->name">
    <p class="state is-{{ $quote->status }}">{{ __("admin.quote_status.{$quote->status}") }}</p>
    <dl class="facts">
        @if ($quote->service)<div><dt>{{ label('fields.service_id') }}</dt><dd>{{ $quote->service->t('title') }}</dd></div>@endif
        @foreach ($quote->facts() as $fact)
            <div><dt>{{ $fact['question'] }}</dt><dd class="pre">{{ $fact['answer'] }}</dd></div>
        @endforeach
        @if ($quote->note)<div><dt>{{ label('fields.note') }}</dt><dd class="pre">{{ $quote->note }}</dd></div>@endif
        <div><dt>{{ label('fields.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $quote->phone) }}">{{ $quote->phone }}</a></dd></div>
        @if ($quote->email)<div><dt>{{ label('fields.email') }}</dt><dd><a href="mailto:{{ $quote->email }}">{{ $quote->email }}</a></dd></div>@endif
        <div><dt>{{ __('admin.language') }}</dt><dd>{{ App\Support\Locales::name($quote->locale) }}</dd></div>
        <div><dt>{{ __('admin.received') }}</dt><dd>{{ $quote->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</dd></div>
        @if ($quote->offered_at)<div><dt>{{ __('admin.quote_offered_at') }}</dt><dd>{{ $quote->offered_at->isoFormat('D MMMM YYYY, HH:mm') }}</dd></div>@endif
    </dl>

    <section>
        <h2>{{ __('admin.quote_offer') }}</h2>
        <form method="post" action="{{ route('admin.quotes.offer', $quote) }}">
            @csrf @method('put')
            <div class="short">@include('admin.partials.input', ['name' => 'price', 'text' => __('admin.quote_price'), 'value' => $quote->price, 'required' => true, 'hint' => __('admin.quote_price_hint')])</div>
            @include('admin.partials.input', ['name' => 'message', 'text' => __('admin.quote_message'), 'value' => $quote->message, 'rows' => 5, 'lang' => $quote->locale, 'hint' => __('admin.quote_message_hint', ['language' => App\Support\Locales::name($quote->locale)])])
            <p class="hint">{{ $quote->email ? __('admin.quote_mail') : __('admin.visitor_no_mail') }}</p>
            <div class="buttons">
                <button class="button">{{ $quote->email ? __('admin.quote_send') : __('admin.save') }}</button>
                @if ($quote->offered_at && $quote->whatsapp())
                    <a class="button is-quiet" href="https://wa.me/{{ $quote->whatsapp() }}?text={{ rawurlencode(trim(setting('name')."\n{$quote->price}\n\n{$quote->message}")) }}" target="_blank" rel="noopener">{{ __('admin.quote_whatsapp') }}</a>
                @endif
            </div>
        </form>
    </section>

    @php
        $next = match ($quote->status) {
            'new' => ['declined'],
            'offered' => ['accepted', 'declined'],
            default => ['new'],
        };
    @endphp
    <form class="buttons" method="post" action="{{ route('admin.quotes.update', $quote) }}">
        @csrf @method('patch')
        @foreach ($next as $status)
            <button class="button is-quiet" name="status" value="{{ $status }}">{{ __("admin.set_quote_status.{$status}") }}</button>
        @endforeach
    </form>
    @include('admin.partials.delete', ['action' => route('admin.quotes.destroy', $quote)])
</x-admin-layout>
