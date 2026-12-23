<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuoteOffered;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $filter = in_array($request->query('show'), Quote::STATUSES, true) ? $request->query('show') : 'all';
        $search = trim((string) $request->query('q'));

        return view('admin.quotes.index', [
            'filter' => $filter,
            'quotes' => Quote::query()->with('service')->latest()->latest('id')
                ->when($filter !== 'all', fn ($query) => $query->where('status', $filter))
                ->when($search !== '', fn ($query) => $query->where(
                    fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('phone', "%{$search}%")
                ))
                ->paginate(50)->withQueryString(),
        ]);
    }

    public function show(Quote $quote): View
    {
        return view('admin.quotes.show', ['quote' => $quote->load('service')]);
    }

    /** Write down the price, and email it when the visitor left an address. */
    public function offer(Request $request, Quote $quote): RedirectResponse
    {
        $data = $request->validate([
            'price' => ['required', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:3000'],
        ], [], ['price' => __('admin.quote_price'), 'message' => __('admin.quote_message')]);

        $quote->update([...$data, 'status' => 'offered', 'offered_at' => now()]);

        if (! $quote->email) {
            return back()->with('status', __('admin.quote_saved'));
        }

        $sent = rescue(function () use ($quote) {
            Mail::to($quote->email)->send(new QuoteOffered($quote));

            return true;
        }, false);

        return $sent
            ? back()->with('status', __('admin.quote_sent'))
            : back()->withErrors(['status' => __('admin.quote_not_sent')]);
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $quote->update($request->validate(['status' => ['required', Rule::in(Quote::STATUSES)]]));

        return back()->with('status', __('admin.saved'));
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('status', __('admin.deleted'));
    }
}
