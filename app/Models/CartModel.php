<?php

namespace App\Models;

use CodeIgniter\Model;
class CartModel extends Model
{
    protected $table            = 'cart';
    protected $primaryKey       = 'cart_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    protected $allowedFields    = [
        'user_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
    ];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'date';
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
}
