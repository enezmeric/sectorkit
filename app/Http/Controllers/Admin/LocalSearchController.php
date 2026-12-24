<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\LocalSearch;
use Illuminate\View\View;

class LocalSearchController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.local-search', ['checks' => LocalSearch::checks(), 'outside' => LocalSearch::OUTSIDE]);
    }
}
