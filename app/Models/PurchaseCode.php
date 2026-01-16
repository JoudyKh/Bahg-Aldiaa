<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PurchaseCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'expire_date',
        'usage_limit',
    ];
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(Section::class, 'purchase_code_section');
    }

}
