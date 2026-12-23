{{-- What to do when it cannot wait. Only for packs with 'urgent' => true, the owner can switch it off. --}}
@if (sector()->get('urgent') && setting('show_urgent', true))
    <section class="urgent">
        <div class="wrap">
            <strong>{{ label('urgent.title') }}</strong>
            <p>{{ label('urgent.text') }}</p>
            @if (sector()->get('urgent') === 'call' && setting('phone'))
                <a class="urgent-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}">{{ setting('phone') }}</a>
            @endif
        </div>
    </section>
@endif
