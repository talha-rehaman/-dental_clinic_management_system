<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockCheckLog extends Model
{
    protected $guarded = [];
    
    public function item()
    {
        return $this->belongsTo(StockItem::class, 'stock_item_id');
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}

