# {!! setting('name', config('app.name')) !!}

> {!! setting('meta_description') !!}

- {!! label('reach.address') !!}: {!! setting('address') !!}
@if ($map = App\Support\Place::link())
- {!! label('reach.map') !!}: {!! $map !!}
@endif
@if ($areas = App\Support\Place::areas())
- {!! label('areas.title') !!}: {!! implode(', ', $areas) !!}
@endif
- {!! label('reach.phone') !!}: {!! setting('phone') !!}
- {!! label('reach.email') !!}: {!! setting('email') !!}
@foreach (App\Support\Profiles::all() as $name => $url)
- [{!! $name !!}]({!! $url !!})
@endforeach
@foreach (sector()->actions() as $action)
- [{!! $action['text'] !!}]({{ $action['url'] }})
@endforeach

## {!! label('hours.title') !!}

@foreach (app(App\Support\OpeningHours::class)->week() as $row)
- {!! $row['day'] !!}: {!! $row['hours'] ?? label('hours.closed') !!}
@endforeach

## {!! label('services') !!}

@foreach ($services as $service)
- [{!! $service->t('title') !!}]({{ lroute('services.show', $service->t('slug')) }}): {!! $service->t('summary') !!}{!! collect([$service->t('price'), $service->duration ? label('minutes', ['count' => $service->duration]) : null])->filter()->map(fn ($fact) => " {$fact}.")->join('') !!}
@endforeach

## {!! label('team') !!}

@foreach ($team as $member)
- [{!! $member->name !!}]({{ lroute('team.show', $member->t('slug')) }}): {!! $member->t('title') !!}
@endforeach

## {!! label('faq') !!}

@foreach ($faqs as $faq)
- {!! $faq->t('question') !!} {!! $faq->t('answer') !!}
@endforeach
