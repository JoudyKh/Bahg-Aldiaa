<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class UserOrder extends Model
{
    use HasFactory, HasTranslations;
    protected $fillable = [
        'user_id',
        'status',
        'total_price',
        'location_id',
    ];
    public $translatable = ['status'];
    protected $casts = [
        'status' => 'array',
    ];
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }
    public function order_products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id')
            ->withPivot('count');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function location(){
        return $this->belongsTo(userLocation::class, 'location_id');
    }
}