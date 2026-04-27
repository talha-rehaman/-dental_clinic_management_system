<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    protected $guarded = [];
    protected $appends = ['computed_status'];

    public function getComputedStatusAttribute()
    {
        // Expired logic
        if ($this->expiry_date) {
            $today = \Carbon\Carbon::today();
            $expDate = \Carbon\Carbon::parse($this->expiry_date)->startOfDay();
            if ($today->diffInDays($expDate, false) <= 30) {
                return 'expiring';
            }
        }

        if ($this->par_level == 0) return 'ok'; // avoid division by zero

        $ratio = $this->current_quantity / $this->par_level;

        if ($this->is_fill_item) {
            if ($ratio >= 0.75) return 'critical';
        } else {
            if ($ratio <= 0.20) return 'low';
        }

        return 'ok';
    }

    public function surgery()
    {
        return $this->belongsTo(Surgery::class);
    }
}

