<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_number', 'user_id', 'recipient_name', 'recipient_phone',
        'shipping_address', 'city', 'postal_code', 'note',
        'payment_method', 'payment_status', 'payment_reference', 'paid_at',
        'order_status', 'subtotal', 'shipping_cost', 'total',
    ];
}