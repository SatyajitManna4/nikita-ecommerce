<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'order_id';
    protected $createdField  = 'created_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes   = true;


    protected $allowedFields    = [
            'user_id',
            'total_amount',
            'status',
            'created_at',      
    ];

  
}
