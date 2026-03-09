<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class customers extends Model
{
    protected $fillable = ['customer_code', 'customer_name', 'email', 'phone', 'address', 'city', 'province', 'postal_code', 'status'];
    
}
