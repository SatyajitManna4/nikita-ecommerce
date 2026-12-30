<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'orderitem';
    protected $primaryKey       = 'order_item_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useSoftDeletes   = true;
    protected $createdField     = 'created_at';
    protected $deletedField     = 'deleted_at';
    protected $dateFormat       = 'date';
    protected $useTimestamps    = false;

    protected $allowedFields    = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'created_at',
        'deleted_at',
    ];
}
