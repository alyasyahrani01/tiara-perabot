<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomRequestModel extends Model
{
    protected $table            = 'custom_requests';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'request_number', 'user_id', 'description', 'length_cm', 'width_cm', 'height_cm',
        'estimated_budget', 'reference_image', 'contact_name', 'contact_phone',
        'contact_email', 'city', 'status', 'quoted_price', 'admin_note',
    ];
}