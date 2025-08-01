<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesData extends Model
{
    protected $table = 'sales_data';

    protected $fillable = [
        'hora',
        'pedidos_minimos',
        'store_id',
        'app'
    ];

    protected $casts = [
        'hora' => 'integer',
        'pedidos_minimos' => 'decimal:2',
        'store_id' => 'integer',
        'app' => 'integer',
    ];

    public function storeWebsite()
    {
        return $this->belongsTo(StoreWebsite::class, 'store_id', 'website_id');
    }
}