{{-- A portrait with the enamel door plate of the room below it. --}}
<a class="door" href="{{ lroute('team.show', $member->t('slug')) }}">
    @if ($member->photo)
        <img src="{{ media($member->photo) }}" alt="" loading="lazy">
    @endif
    <span class="plate plate-member">
        <span class="plate-name">{{ $member->name }}</span>
        <span class="plate-title">{{ $member->t('title') }}</span>
        @if ($member->room)<span class="plate-room">{{ $member->room }}</span>@endif
    </span>
</a>
