{{-- A barber with the number of the chair. --}}
<a class="barber" href="{{ lroute('team.show', $member->t('slug')) }}">
    @if ($member->photo)
        <img src="{{ media($member->photo) }}" alt="" loading="lazy">
    @endif
    @if ($member->room)<span class="barber-chair">{{ label('chair', ['number' => $member->room]) }}</span>@endif
    <span class="barber-name">{{ $member->name }}</span>
    <span class="member-title">{{ $member->t('title') }}</span>
</a>
