<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;


class User extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'user_id'=>[
                'type'=>'INT',
                'unsigned'=>true,
                'auto_increment'=>true,
                'constraint' => 11
            ],
            'username'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>100,
            ],
              'email'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>150,
            ],
            'phone_no' => [
             'type'       => 'VARCHAR',
             'constraint' => 15,
              'null'       => false, 
              ],

               'password'=>[
                'type'=>'VARCHAR',
                'null'=>false,
                'constraint'=>255,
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
          $this->forge->addKey('user_id',true);
          $this->forge->addUniqueKey('email');
          $this->forge->addUniqueKey('phone_no');
          $this->forge->createTable('users');
    }
    

    public function down()
    {
       $this->forge->dropTable('users');
    }
}
