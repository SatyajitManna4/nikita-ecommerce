<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderitemModel extends Model
{
    protected $table           = 'orderitem';
    protected $primaryKey      = 'order_item_id';
    protected $createdField  = 'created_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes   = true;


    protected $allowedFields    = [
            'order_id',
            'product_id',     
            'quantity', 
            'price',
    ];

  
}
