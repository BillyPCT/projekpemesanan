<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code', 'customer_name', 'customer_phone',
        'pickup_date', 'method', 'notes',
        'total_amount', 'status', 'confirmed_at',
    ];

    protected $casts = [
        'pickup_date'  => 'date',
        'confirmed_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateCode(): string
    {
        $prefix = 'BBP-' . date('Ymd');
        $last   = self::whereDate('created_at', today())->count() + 1;
        return $prefix . '-' . str_pad($last, 3, '0', STR_PAD_LEFT);
    }

    public function getTotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => '⏳ Menunggu Konfirmasi',
            'confirmed' => '✅ Dikonfirmasi',
            'ready'     => '🍛 Siap Diambil',
            'completed' => '🎉 Selesai',
            'cancelled' => '❌ Dibatalkan',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => '#E8A020',
            'confirmed' => '#2D7A4F',
            'ready'     => '#1B5E3B',
            'completed' => '#38A169',
            'cancelled' => '#E53E3E',
            default     => '#6B6460',
        };
    }

    public function getWhatsappMessageAttribute(): string
    {
        $items = $this->items->map(fn($i) =>
            "- {$i->menu_name} x{$i->quantity} (Rp " . number_format($i->subtotal, 0, ',', '.') . ")"
        )->implode("\n");

        return urlencode(
            "🍛 *Pesanan Pakistani Baba Biryani*\n\n" .
            "📋 Kode: {$this->order_code}\n" .
            "👤 Nama: {$this->customer_name}\n" .
            "📅 Tanggal: " . $this->pickup_date->format('d/m/Y') . "\n" .
            "🚗 Metode: " . ($this->method === 'pickup' ? 'Ambil Sendiri' : 'Pesan Antar') . "\n\n" .
            "📋 *Menu dipesan:*\n{$items}\n\n" .
            "💰 Total: {$this->total_formatted}\n" .
            ($this->notes ? "📝 Catatan: {$this->notes}\n" : '') .
            "\nMohon konfirmasi pesanan. Terima kasih!"
        );
    }
}
