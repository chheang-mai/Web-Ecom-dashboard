<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoesBrand extends Model
{
    use HasFactory;

    // Specify the exact table name if it's different from default pluralization
    protected $table = 'shoe_brands';

    // Allow mass assignment for these fields (adjust if needed)
    protected $fillable = [
        'name',
        'average_sales',
    ];
}
