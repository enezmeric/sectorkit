<a class="member" href="{{ lroute('team.show', $member->t('slug')) }}">
    @if ($member->photo)
        <img src="{{ Storage::disk('public')->url($member->photo) }}" alt="" loading="lazy">
    @endif
    <span class="member-name">{{ $member->name }}</span>
    <span class="member-title">{{ $member->t('title') }}</span>
</a>
