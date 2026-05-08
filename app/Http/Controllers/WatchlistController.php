<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlistItems = auth()->user()->watchlist()->with('movie')->latest()->paginate(12);
        return view('watchlist.index', compact('watchlistItems'));
    }

    public function destroy($id)
    {
        $watchlist = auth()->user()->watchlist()->findOrFail($id);
        $watchlist->delete();
        return back()->with('message', 'Removed from watchlist');
    }
}
