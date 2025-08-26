<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;
    
    protected $table = 'table_productos';
    protected $fillable = [
        'seller_sku',
        'name',
        'category',
        'categories',
        'description',
        'brand',
        'shipment_type',
        'product_id',
        'condition',
        'megapixels',
        'optical_zoom',
        'system_memory',
        'number_cpus',
        'network',
        'operator_code',
        'price',
        'stock',
        'status',
        'codigo_barras',
        'statusF',
        'statusE',
        'image'
    ];
}
