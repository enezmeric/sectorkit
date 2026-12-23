<details name="day" @if ($date === $openDay) open @endif>
    <summary>{{ $times->first()->isoFormat('dddd D MMMM') }} <span class="muted">{{ trans_choice('site.appointment.free', $times->count()) }}</span></summary>
    <div class="slots">
        @foreach ($times as $time)
            <label class="slot">
                <input type="radio" name="time" value="{{ $time->format('Y-m-d H:i') }}" required @checked($selectedTime === $time->format('Y-m-d H:i'))>
                <span>{{ $time->format('H:i') }}</span>
            </label>
        @endforeach
    </div>
</details>
