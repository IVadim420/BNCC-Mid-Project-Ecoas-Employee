<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    Use HasFactory;

    protected $fillable = ['name', 'age', 'address', 'phone_number'];
}
