<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $fillable = [
        'image' ,
        'video' ,
        'name',
        'description',
        'email',
        'phone',
        'location',
        'is_special',
    ];
    public $translatable = [
        'name',
        'description',
        'location',
    ];
    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function images()
    {
        return $this->hasMany(BranchImage::class);
    }
    public function employees(){
        return $this->hasMany(Employee::class, 'branch_id');
    }
}
