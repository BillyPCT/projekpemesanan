<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Review;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function home()
    {
        $totalOrders   = \App\Models\Order::where('status', '!=', 'cancelled')->count();
        $avgRating     = Review::visible()->avg('rating') ?? 4.9;
        $featuredMenus = MenuItem::available()->where('is_popular', true)->take(4)->get();

        return view('home', compact('totalOrders', 'avgRating', 'featuredMenus'));
    }

    public function index(Request $request)
    {
        $cat   = $request->get('kategori', 'all');
        $query = MenuItem::orderBy('is_popular', 'desc')->orderBy('id');

        if ($cat !== 'all') {
            $query->where('category', $cat);
        }

        $menus = $query->get();

        return view('menu.index', compact('menus', 'cat'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function ulasan()
    {
        $reviews     = Review::visible()->latest()->get();
        $avg         = Review::visible()->avg('rating') ?? 4.9;
        $total       = Review::visible()->count();
        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = Review::visible()->where('rating', $i)->count();
            $distribution[$i] = $total > 0 ? round($count / $total * 100) : 0;
        }

        return view('ulasan', compact('reviews', 'avg', 'total', 'distribution'));
    }
}
