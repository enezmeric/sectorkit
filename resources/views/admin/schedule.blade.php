<x-admin-layout :title="__('admin.schedule')">
    <form method="post" action="{{ route('admin.schedule.update') }}">
        @csrf @method('put')
        <p class="hint">{{ __('admin.hours_hint') }}</p>
        <div class="week">
            @for ($day = 1; $day <= 7; $day++)
                @php $name = now()->startOfWeek(1)->addDays($day - 1)->isoFormat('dddd'); @endphp
                <fieldset>
                    <legend>{{ $name }}</legend>
                    @foreach (['opens_at' => 'opens', 'closes_at' => 'closes', 'break_starts_at' => 'break_start', 'break_ends_at' => 'break_end'] as $column => $text)
                        @include('admin.partials.input', ['name' => "days.{$day}.{$column}", 'text' => __("admin.{$text}"), 'type' => 'time', 'value' => $hours->get($day)?->{$column}])
                    @endforeach
                </fieldset>
            @endfor
        </div>
        @if (sector()->offers('appointments'))
            <h2>{{ __('admin.booking_title') }}</h2>
            <div class="short">
                @foreach (['slot_minutes' => 30, 'visit_minutes' => null, 'booking_days' => 30, 'booking_notice' => 120] as $key => $default)
                    @include('admin.partials.input', ['name' => $key, 'text' => __("admin.{$key}"), 'type' => 'number', 'value' => setting($key, $default), 'required' => $default !== null, 'hint' => $default === null ? __("admin.{$key}_hint") : null])
                @endforeach
            </div>
        @endif
        <button class="button">{{ __('admin.save') }}</button>
    </form>

    <section>
        <h2>{{ __('admin.closures') }}</h2>
        <p class="hint">{{ __(sector()->offers('appointments') ? 'admin.closures_hint' : 'admin.closures_hint_plain') }}</p>
        <ul class="rows">
            @foreach ($closures as $closure)
                <li class="row">
                    <span class="what"><strong>{{ $closure->date->isoFormat('dddd D MMMM YYYY') }}</strong> <span>{{ $closure->t('reason') }}</span></span>
                    <form method="post" action="{{ route('admin.closures.destroy', $closure) }}">@csrf @method('delete')<button class="link">{{ __('admin.delete') }}</button></form>
                </li>
            @endforeach
        </ul>
        <form class="inline" method="post" action="{{ route('admin.closures.store') }}">
            @csrf
            @include('admin.partials.input', ['name' => 'date', 'text' => __('admin.date'), 'type' => 'date', 'required' => true])
            @foreach (App\Support\Locales::codes() as $locale)
                @include('admin.partials.input', ['name' => "reason.{$locale}", 'text' => __('admin.reason').' ('.App\Support\Locales::name($locale).')', 'lang' => $locale])
            @endforeach
            <button class="button is-quiet">{{ __('admin.add') }}</button>
        </form>
    </section>
</x-admin-layout>
