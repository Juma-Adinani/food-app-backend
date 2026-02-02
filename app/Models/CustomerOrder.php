<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    use HasFactory;
    public $table = 'customer_order';
    public $timestamps = true;
    protected $guarded = [];

    public function restaurants()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    public function customers()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
