<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function toggle(Movie $movie)
    {
        $existing = Wishlist::where('user_id', auth()->id())
            ->where('movie_id', $movie->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $msg = 'Film dihapus dari wishlist.';
        } else {
            Wishlist::create(['user_id' => auth()->id(), 'movie_id' => $movie->id]);
            $msg = 'Film ditambahkan ke wishlist!';
        }

        return back()->with('success', $msg);
    }

    public function index()
    {
        $wishlists = Wishlist::with('movie')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('wishlist.index', compact('wishlists'));
    }
}
