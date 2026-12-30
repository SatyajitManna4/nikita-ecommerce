<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table          = 'products';
    protected $primaryKey     = 'product_id';
    protected $useSoftDeletes = true;

    protected $useTimestamps  = true;
    protected $dateFormat     = 'date';
    protected $createdField   = 'created_at';
    protected $updatedField   = '';
    protected $deletedField   = 'deleted_at';

    protected $allowedFields  = [
        'product_name',
        'description',
        'image',
        'price',
        'stock_quantity',
    ];
}
