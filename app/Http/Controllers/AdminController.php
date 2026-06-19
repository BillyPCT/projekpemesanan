<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'pending'         => Order::where('status', 'pending')->count(),
            'confirmed'       => Order::where('status', 'confirmed')->count(),
            'today_orders'    => Order::whereDate('created_at', today())->count(),
            'today_revenue'   => Order::whereDate('created_at', today())
                                      ->where('status', '!=', 'cancelled')
                                      ->sum('total_amount'),
            'total_revenue'   => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        $recentOrders = Order::with('items')->latest()->take(10)->get();
        $menus        = MenuItem::orderBy('category')->orderBy('name')->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'menus'));
    }

    public function orders(Request $request)
    {
        $status  = $request->get('status');
        $search  = $request->get('search');
        $query   = Order::with('items')->latest();

        if ($status) $query->where('status', $status);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('order_code', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20);
        return view('admin.orders', compact('orders', 'status', 'search'));
    }

    public function orderDetail(int $id)
    {
        $order = Order::with('items.menuItem')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,ready,completed,cancelled']);
        $order = Order::findOrFail($id);
        $order->update([
            'status'       => $request->status,
            'confirmed_at' => in_array($request->status, ['confirmed', 'ready', 'completed'])
                              ? ($order->confirmed_at ?? now())
                              : $order->confirmed_at,
        ]);
        return back()->with('success', 'Status pesanan diperbarui!');
    }

    public function menus()
    {
        $menus = MenuItem::orderBy('category')->orderBy('name')->get();
        return view('admin.menus', compact('menus'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|in:biryani,minuman,pelengkap',
            'image_url'   => 'nullable|url',
        ]);

        MenuItem::create($request->only([
            'name','description','price','category','image_url',
            'is_available','is_popular','is_spicy','spicy_level','coming_soon',
        ]) + ['is_available' => $request->boolean('is_available', true)]);

        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function updateMenu(Request $request, int $id)
    {
        $menu = MenuItem::findOrFail($id);
        $request->validate([
            'name'  => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        $menu->update([
            'name'         => $request->name,
            'description'  => $request->description,
            'price'        => $request->price,
            'category'     => $request->category,
            'image_url'    => $request->image_url,
            'is_available' => $request->boolean('is_available'),
            'is_popular'   => $request->boolean('is_popular'),
            'is_spicy'     => $request->boolean('is_spicy'),
            'spicy_level'  => $request->spicy_level,
            'coming_soon'  => $request->boolean('coming_soon'),
        ]);

        return back()->with('success', 'Menu berhasil diupdate!');
    }

    public function destroyMenu(int $id)
    {
        MenuItem::findOrFail($id)->delete();
        return back()->with('success', 'Menu berhasil dihapus!');
    }
}
