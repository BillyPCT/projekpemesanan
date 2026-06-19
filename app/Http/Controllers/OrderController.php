<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $menus = MenuItem::available()->get();
        return view('orders.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'pickup_date'    => 'required|date|after_or_equal:today',
            'method'         => 'required|in:pickup,delivery',
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:menu_items,id',
            'items.*.qty'    => 'required|integer|min:1|max:99',
        ], [
            'customer_name.required'  => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'pickup_date.required'    => 'Tanggal pengambilan wajib diisi.',
            'pickup_date.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'method.required'         => 'Pilih metode pengambilan.',
            'items.required'          => 'Pilih minimal 1 menu.',
            'items.min'               => 'Pilih minimal 1 menu.',
        ]);

        DB::beginTransaction();
        try {
            $total = 0;
            $orderItemsData = [];

            foreach ($request->items as $item) {
                $menu = MenuItem::findOrFail($item['id']);
                if (!$menu->is_available || $menu->coming_soon) {
                    return back()->withErrors(['items' => "Menu '{$menu->name}' tidak tersedia."]);
                }
                $subtotal = $menu->price * $item['qty'];
                $total += $subtotal;
                $orderItemsData[] = [
                    'menu_item_id' => $menu->id,
                    'menu_name'    => $menu->name,
                    'unit_price'   => $menu->price,
                    'quantity'     => $item['qty'],
                    'subtotal'     => $subtotal,
                ];
            }

            $order = Order::create([
                'order_code'     => Order::generateCode(),
                'customer_name'  => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'pickup_date'    => $request->pickup_date,
                'method'         => $request->method,
                'notes'          => $request->notes,
                'total_amount'   => $total,
                'status'         => 'pending',
            ]);

            foreach ($orderItemsData as $d) {
                $d['order_id'] = $order->id;
                OrderItem::create($d);
            }

            DB::commit();

            return redirect()->route('order.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan, coba lagi.'])->withInput();
        }
    }

    public function success(int $id)
    {
        $order = Order::with('items')->findOrFail($id);
        $waNumber = env('WHATSAPP_NUMBER', '6282199988214');
        return view('orders.success', compact('order', 'waNumber'));
    }
}
