<a class="member" href="{{ lroute('team.show', $member->t('slug')) }}">
    @if ($member->photo)
        <img src="{{ media($member->photo) }}" alt="" loading="lazy">
    @else
        <span class="member-table">@include('sector::partials.table')</span>
    @endif
    <span class="member-name">{{ $member->name }}</span>
    <span class="member-title">{{ $member->t('title') }}</span>
</a>
