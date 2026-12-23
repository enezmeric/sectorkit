<x-admin-layout :title="now()->isoFormat('dddd D MMMM')">
    <x-slot:actions>
        <span class="quick">
            <a class="button is-quiet" href="{{ route('admin.content.create', 'posts') }}">{{ __('admin.new_post') }}</a>
            <a class="button is-quiet" href="{{ route('admin.schedule') }}">{{ __('admin.add_closure') }}</a>
        </span>
    </x-slot>

    <ul class="tiles">
        @foreach ($tiles as [$text, $number, $link])
            <li><a href="{{ $link }}"><strong>{{ $number }}</strong> {{ $text }}</a></li>
        @endforeach
    </ul>

    @if (in_array(false, array_column($steps, 'done'), true))
        <section class="steps">
            <h2>{{ __('admin.steps_title') }}</h2>
            <ol>
                @foreach ($steps as $key => $step)
                    <li @class(['is-done' => $step['done']])>
                        <span class="step-mark">@if ($step['done'])<x-icon name="check"/><span class="sr-only">{{ __('admin.done') }}</span>@endif</span>
                        <a href="{{ $step['link'] }}">{{ __("admin.steps.{$key}") }}</a>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    @if (sector()->offers('appointments'))
        <section>
            <h2>{{ $today->isEmpty() ? __('admin.today_empty') : trans_choice('admin.today_count', $today->count()) }}</h2>
            @include('admin.partials.appointment-rows', ['appointments' => $today, 'timeOnly' => true])
        </section>
        <section>
            <h2>{{ __('admin.pending_title') }}</h2>
            @if ($pending->isEmpty())<p class="muted">{{ __('admin.pending_empty') }}</p>@endif
            @include('admin.partials.appointment-rows', ['appointments' => $pending])
        </section>
    @endif
    @if (sector()->offers('quotes'))
        <section>
            <h2>{{ __('admin.quotes_title') }}</h2>
            @if ($quotes->isEmpty())<p class="muted">{{ __('admin.quotes_empty') }}</p>@endif
            @include('admin.partials.quote-rows')
        </section>
    @endif
    <section>
        <h2>{{ __('admin.unread_title') }}</h2>
        @if ($unread->isEmpty())<p class="muted">{{ __('admin.unread_empty') }}</p>@endif
        @include('admin.partials.message-rows', ['messages' => $unread])
    </section>
</x-admin-layout>
