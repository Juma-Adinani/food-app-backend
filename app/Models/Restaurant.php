<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;
    public $table = 'restaurant';
    public $timestamps = true;
    protected $guarded = [];

    public function workers()
    {
        return $this->hasMany(RestaurantWorker::class);
    }

    public function orders()
    {
        return $this->hasMany(CustomerOrder::class);
    }
}
