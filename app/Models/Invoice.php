<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['customer_name', 'total_amount'];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
