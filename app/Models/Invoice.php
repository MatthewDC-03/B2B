<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'invoice_number',
        'status', // unpaid, paid, void
        'total_amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public static function generateInvoiceNumber($sellerId): string
    {
        $date = date('Ymd');
        $unique = strtoupper(substr(uniqid('INV'), -6));
        return "INV-S{$sellerId}-{$date}-{$unique}";
    }

    /**
     * Recalculate and persist the total from invoice items.
     */
    public function recalculateTotal(): void
    {
        $sum = $this->items()->sum('total_price');
        $this->total_amount = $sum;
        $this->save();
    }
}
