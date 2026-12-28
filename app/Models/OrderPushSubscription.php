<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPushSubscription extends Model
{
    protected $fillable = ['order_id', 'endpoint', 'public_key', 'auth_token'];
}
