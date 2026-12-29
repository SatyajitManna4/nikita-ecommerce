<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'user_id';
    protected $createdField  = 'created_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes   = true;


    protected $allowedFields    = [
            'username',
            'email',
            'phone_no',
            'password',
            'created_at',
            'deleted_at',
            
    ];

  
}
