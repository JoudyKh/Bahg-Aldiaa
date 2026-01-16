<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
    ];
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function orders(){
        return $this->hasMany(UserOrder::class, 'location_id');
    }
}
