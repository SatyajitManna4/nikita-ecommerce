<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class Order extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'order_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
                'constraint' => 11,
            ],

           'user_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'constraint' => 11,
            ],

            'total_amount'=> [
               'type'       => 'DECIMAL',
               'constraint' => '10,2',
                'unsigned'   => true,
                'null'       => false,
                'default'    => '0.00',
],   
                   'shipping_address' => [
                   'type'      => 'VARCHAR',
                    'constraint' => 255,
                    'null'=> false, 
],

           'status' => [
            'type'       => 'ENUM',
            'constraint' => ['PENDING', 'CONFIRMED', 'SHIPPED', 'DELIVERED', 'CANCELLED'],
            'default'    => 'PENDING',
             'null'       => false,
],
           'created_at'=>[  
                'type'=>'DATE',
               'default'=>new RawSql('(CURRENT_DATE)'),
            ],
         ]);
         $this->forge->addKey('order_id',true);
        $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE'); // update delete (cascade)
          $this->forge->createTable('orders'); 
    }

    public function down()
    {
        $this->forge->dropTable('orders'); 
    }
}
