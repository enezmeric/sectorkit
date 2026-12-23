{{-- An enamel door plate, the way practices sign their doors. --}}
<a class="plate plate-member" href="{{ lroute('team.show', $member->t('slug')) }}">
    @if ($member->photo)
        <img src="{{ Storage::disk('public')->url($member->photo) }}" alt="" loading="lazy">
    @endif
    <span class="plate-name">{{ $member->name }}</span>
    <span class="plate-title">{{ $member->t('title') }}</span>
    @if ($member->room)<span class="plate-room">{{ $member->room }}</span>@endif
</a>
