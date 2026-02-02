<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantWorker extends Model
{
    use HasFactory;
    public $table = 'restaurant_worker';
    public $timestamps = true;
    protected $guarded = [];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function restaurants()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }
}
