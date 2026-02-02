<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    public $table = 'order';
    public $timestamps = true;
    protected $guarded = [];

    public function foods()
    {
        return $this->belongsTo(Food::class, 'food_id');
    }
}
