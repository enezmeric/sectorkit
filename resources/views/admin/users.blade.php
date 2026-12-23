<x-admin-layout :title="__('admin.users')">
    <p class="hint is-intro">{{ __('admin.users_hint') }}</p>
    <ul class="rows">
        @foreach ($users as $user)
            <li class="row">
                <span class="what"><strong>{{ $user->name }}</strong> <span>{{ $user->email }}</span></span>
                @if ($user->is(auth()->user()))
                    <span class="state">{{ __('admin.you') }}</span>
                @else
                    @include('admin.partials.delete', ['action' => route('admin.users.destroy', $user)])
                @endif
            </li>
        @endforeach
    </ul>
    <section>
        <h2>{{ __('admin.add_user') }}</h2>
        <form class="short" method="post" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.partials.input', ['name' => 'name', 'text' => __('admin.account_name'), 'required' => true])
            @include('admin.partials.input', ['name' => 'email', 'text' => __('admin.account_email'), 'type' => 'email', 'required' => true])
            @include('admin.partials.input', ['name' => 'password', 'text' => __('admin.password'), 'type' => 'password', 'extra' => 'new-password', 'required' => true, 'hint' => __('admin.password_hint')])
            @include('admin.partials.input', ['name' => 'current_password', 'text' => __('admin.your_password'), 'type' => 'password', 'extra' => 'current-password', 'required' => true])
            <button class="button">{{ __('admin.add') }}</button>
        </form>
    </section>
</x-admin-layout>
