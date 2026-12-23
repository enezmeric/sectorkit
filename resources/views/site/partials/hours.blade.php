<table class="hours">
    <caption class="sr-only">{{ label('hours.title') }}</caption>
    @foreach (app(App\Support\OpeningHours::class)->week() as $row)
        <tr @class(['is-today' => $row['today']])>
            <th scope="row">{{ $row['day'] }}</th>
            <td>
                {{ $row['hours'] ?? label('hours.closed') }}
                @if ($row['break'])<small>{{ $row['break'] }}</small>@endif
            </td>
        </tr>
    @endforeach
</table>
