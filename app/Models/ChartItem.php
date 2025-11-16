<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartItem extends Model
{
    use HasFactory;

    protected $fillable = ['chart_id', 'product_id', 'qty', 'price'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function chart()
    {
        return $this->belongsTo(Chart::class);
    }
}
