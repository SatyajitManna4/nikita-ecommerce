<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'product_id';
    protected $createdField  = 'created_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes   = true;


    protected $allowedFields    = [
            'product_name',
            'description',
            'image',
            'price',
            'stock_quantity',
            'created_at',
            'deleted_at',         
    ];

  
}
