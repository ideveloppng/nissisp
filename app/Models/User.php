<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'service_number',
        'phone',
        'role',
        'group_id',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Route notifications for the Termii channel.
     * Formats numbers to 23480...
     */
    public function routeNotificationForTermii($notification)
    {
        // 1. Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $this->phone);

        // 2. Convert '080...' to '23480...'
        if (substr($phone, 0, 1) === '0') {
            return '234' . substr($phone, 1);
        }

        // 3. If it starts with '234', leave it
        if (substr($phone, 0, 3) === '234') {
            return $phone;
        }

        // Fallback: return as is (might fail if not standard)
        return $phone;
    }
}
