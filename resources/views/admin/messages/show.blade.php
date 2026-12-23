<x-admin-layout :title="$message->name">
    <p class="letter">{{ $message->body }}</p>
    <dl class="facts">
        @if ($message->phone)<div><dt>{{ label('fields.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a></dd></div>@endif
        @if ($message->email)<div><dt>{{ label('fields.email') }}</dt><dd>{{ $message->email }}</dd></div>@endif
        <div><dt>{{ __('admin.language') }}</dt><dd>{{ App\Support\Locales::name($message->locale) }}</dd></div>
        <div><dt>{{ __('admin.received') }}</dt><dd>{{ $message->created_at->isoFormat('D MMMM YYYY, HH:mm') }}</dd></div>
    </dl>
    @if ($message->email)<p class="buttons"><a class="button" href="mailto:{{ $message->email }}">{{ __('admin.reply') }}</a></p>@endif
    @include('admin.partials.delete', ['action' => route('admin.messages.destroy', $message)])
</x-admin-layout>
