<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Cho phép Laravel ghi dữ liệu vào các cột này
    protected $fillable = ['order_id', 'amount', 'description', 'status'];
}
