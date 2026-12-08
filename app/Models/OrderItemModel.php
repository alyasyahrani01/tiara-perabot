<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_id', 'product_id', 'variant_id', 'product_name', 'variant_name',
        'dimension', 'finishing', 'unit_price', 'quantity', 'subtotal',
    ];
}