<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    // Allow these fields to be saved to the database
    protected $fillable = [
        'user_id',
        'action',
        'details',
        'ip_address',
        'user_agent'
    ];
}
