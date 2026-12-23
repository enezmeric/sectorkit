{!! __('mail.hello', ['name' => $quote->name]) !!}

{!! __('mail.offer') !!}
{!! $quote->service?->t('title') !!}

{!! __('mail.offer_price') !!}: {!! $quote->price !!}

{!! $quote->message !!}

{!! __('mail.offer_answer') !!}

{!! setting('name') !!}
{!! setting('address') !!}
{!! setting('phone') !!}
