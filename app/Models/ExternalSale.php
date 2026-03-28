<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExternalSale extends Model
{
     protected $connection = 'sales_db';  // Use external DB
    protected $table = 'sales';          // Change if table name is different
    public $timestamps = true;           // or false, depending on your table
}
