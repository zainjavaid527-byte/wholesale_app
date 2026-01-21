<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    /** @use HasFactory<\Database\Factories\ClientFactory> */
    use HasFactory;
  
    // Mass assignable fields
    protected $fillable = [
        'customer_name',
        'phone',
        'whatsapp',
        'address',
        'customer_type',
    ];
}
