<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product_id',
        'description',
        'unit_price',
        'quantity',
        'total_price',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Related product (if present) for showing thumbnails on invoice lines.
     */
    public function product()
    {
        // Note: product model is named Products in this codebase
        return $this->belongsTo(\App\Models\Products::class, 'product_id');
    }
}
