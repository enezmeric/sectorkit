<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $messages = Message::query()->latest()->when($search !== '', fn ($query) => $query->where(
            fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('body', "%{$search}%")
        ));

        return view('admin.messages.index', ['messages' => $messages->paginate(50)->withQueryString()]);
    }

    public function show(Message $message): View
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', __('admin.deleted'));
    }
}
