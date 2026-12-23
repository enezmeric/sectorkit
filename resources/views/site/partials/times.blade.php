{{-- $days: date => list of ['time' => CarbonImmutable, 'member' => TeamMember] --}}
<div class="next-days">
    @foreach ($days as $date => $times)
        <div>
            <h3>{{ $times[0]['time']->isoFormat('dddd') }} <span>{{ $times[0]['time']->isoFormat('D MMMM') }}</span></h3>
            <ul>
                @foreach (array_slice($times, 0, 4) as $slot)
                    <li>
                        <a class="time" href="{{ lroute('appointment', ['with' => $slot['member']->id, 'time' => $slot['time']->format('Y-m-d H:i')]) }}"
                           aria-label="{{ $slot['time']->isoFormat('dddd D MMMM HH:mm') }}, {{ $slot['member']->name }}">{{ $slot['time']->format('H:i') }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
