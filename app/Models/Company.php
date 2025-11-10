<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    // Which fields can be mass-assigned (optional but nice):
    protected $fillable = [
        'name',
        'address',
        'website',
        'email',
    ];
}
