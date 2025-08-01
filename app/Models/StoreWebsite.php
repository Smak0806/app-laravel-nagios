<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreWebsite extends Model
{
    protected $table = 'store_website';
    protected $primaryKey = 'website_id';
    public $timestamps = false;

    protected $fillable = [
        'website_id',
        'code', 
        'name'
    ];

    protected $casts = [
        'website_id' => 'integer',
    ];
}