<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
       protected $fillable = ['first_name', 'last_name', 'other_name', 'username', 'phone','referral', 'phone_verified_at', 'email', 'email_verified_at', 'password', 'dob', 'image', 'gender', 'user_type', 'status', 'last_seen_date', 'fcm_token', 'country_id', 'state_id', 'town_id', 'address'];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model){
            if(empty($model->id)){
                $model->id = (string) Str::uuid();
            }
        });
    }
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    // uses of the below and also in the user's table why uuid ?? NOTE: i did not use the format on my migration

    // protected $keyType = 'string';
    // public $incrementing = false;
    // public static function booted()
    // {
    //     parent::boot();
    //     static::creating(function ($model) {
    //         $model->id = Str::uuid();
    //     });
    // }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'last_seen_date' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
