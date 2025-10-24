<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
     protected $fillable = [
        'name',
        'cnic',
        'accountNo',
        'accountType',
        'city',
        'address',
        'email',
        'password',
        'balance',
        'source',
        'number',
        'image',
    ];
}
