<ul class="rows">
    @foreach ($messages as $message)
        <li>
            <a href="{{ route('admin.messages.show', $message) }}" @class(['is-unread' => ! $message->read_at])>
                <span class="when"><strong>{{ $message->created_at->isoFormat('D MMM') }}</strong> <span>{{ $message->created_at->format('H:i') }}</span></span>
                <span class="what"><strong>{{ $message->name }}</strong> <span>{{ Str::limit($message->body, 90) }}</span></span>
            </a>
        </li>
    @endforeach
</ul>
