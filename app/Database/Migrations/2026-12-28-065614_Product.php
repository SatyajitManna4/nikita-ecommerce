<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class Product extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'product_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
                'constraint' => 11
            ],
              'product_name'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>100,
            ],
               'description'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>250,
            ],
        
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                 'null'       => true,
             ],
             'price'=>[
                'type'=>'DECIMAL',
                'constraint' => '10,2',
                'unsigned'=>true,
                'null'       => false,
             ],

        'stock_quantity' => [
        'type'       => 'INT',
        'constraint' => 11,
        'unsigned'   => true, 
        'default'    => 0,
    ],

         'created_at'=>[
                'type'=>'DATE',
               'default'=>new RawSql('(CURRENT_DATE)'),
            ],
            'deleted_at' => [
                'type' => 'DATE',
                'null' => true,
           ], 
         ]);
          $this->forge->addKey('product_id',true);
          $this->forge->createTable('products');     
    }
    public function down()
    {
         $this->forge->dropTable('products');
    }
}
