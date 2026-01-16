<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected function asJson($value): bool|string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public $translatable = ['name', 'description'];
    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
        'is_special',
        'quantity',
        'qr',
    ];
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }
    public function section(){
        return $this->belongsToMany(Section::class, 'section_product', 'product_id', 'parent_id');
    }
    public function carts(){
        return $this->belongsToMany(User::class, 'cart_items', 'user_id', 'product_id');
    }
    public function orders(){
        return $this->belongsToMany(UserOrder::class, 'order_items', 'order_id', 'product_id');
    }
    public function users(){
        return $this->belongsToMany(User::class, 'user_favorite', 'product_id', 'user_id');
    }
}
