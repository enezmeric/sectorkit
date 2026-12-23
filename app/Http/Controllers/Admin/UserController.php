<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** People who can sign in to the panel. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['users' => User::query()->where('is_admin', true)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users'],
            'password' => ['required', Password::defaults()],
            'current_password' => ['required', 'current_password'],
        ], [], collect(['name', 'email', 'password', 'current_password'])->mapWithKeys(fn ($key) => [$key => __("admin.account_{$key}")])->all());

        User::createAdmin($data['name'], $data['email'], $data['password']);

        return back()->with('status', __('admin.saved'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);
        $user->delete();

        return back()->with('status', __('admin.deleted'));
    }
}
