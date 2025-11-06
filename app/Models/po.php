<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class po extends Model
{
    protected $guarded = [];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'po_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

        public static function scopeSearch($query, $value)
    {
        $query->where('desc', 'like', '%'.$value.'%')
            ->orWhere('soid', 'like', '%'.$value.'%')
            ->orWhere('comment2', 'like', '%'.$value.'%')
            ->orWhere('comment3', 'like', '%'.$value.'%')
            ->orWhere('comment1', 'like', '%'.$value.'%')
            ->orWhere('comment4', 'like', '%'.$value.'%')
            ->orWhere('comment5', 'like', '%'.$value.'%');
    }

}
