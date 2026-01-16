<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles, SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'first_name',
        'last_name',
        'phone_number',
        'email_verified_at',
        'password',
        'is_active',
        'last_active_at',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getCreatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
    }
    protected $appends = [
        'image',
    ];

    public function getImageAttribute()
    {
        $firstImage = $this->images()->first();
        return $firstImage ? $firstImage->image : null;
    }

    public function images()
    {
        return $this->hasMany(UserImage::class);
    }

    public function fcmTokens()
    {
        return $this->hasMany(UserFcmToken::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function orders()
    {
        return $this->hasMany(UserOrder::class, 'user_id');
    }

    public function cartProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'cart_items', 'user_id', 'product_id')
            ->withPivot(['id', 'user_id', 'product_id', 'count']);
    }
    public function countDistinctCartProducts(): int
    {
        return $this->cartProducts()->count();
    }
    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'user_favorite', 'user_id', 'product_id');
    }
    public function countDistinictFavoriteProducts(): int
    {
        return $this->favorites()->count();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function sentMessage(): HasMany
    {
        $isAdminUser = request()->user()->hasRole(['admin']);

        return $this->hasMany(Message::class, 'sender_id')
            ->where('messages.receiver_id', $isAdminUser ? null : request()->user()->id);
    }

    public function receivedMessage(): HasMany
    {
        $isAdminUser = request()->user()->hasRole(['admin']);
        return $this->hasMany(Message::class, 'receiver_id')
            ->where('messages.sender_id', $isAdminUser ? null : request()->user()->id);
    }
    public function locations()
    {
        return $this->hasMany(userLocation::class, 'user_id');
    }
}
