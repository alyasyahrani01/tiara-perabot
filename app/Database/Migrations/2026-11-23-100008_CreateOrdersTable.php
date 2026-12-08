<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_number'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'recipient_name'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'recipient_phone'   => ['type' => 'VARCHAR', 'constraint' => 20],
            'shipping_address'  => ['type' => 'TEXT'],
            'city'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'postal_code'       => ['type' => 'VARCHAR', 'constraint' => 10],
            'note'              => ['type' => 'TEXT', 'null' => true],
            'payment_method'    => ['type' => 'ENUM', 'constraint' => ['transfer_bank', 'virtual_account', 'qris', 'cod']],
            'payment_status'    => ['type' => 'ENUM', 'constraint' => ['waiting_payment', 'paid', 'cod_pending', 'failed', 'refunded'], 'default' => 'waiting_payment'],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'order_status'      => ['type' => 'ENUM', 'constraint' => ['pending', 'processing', 'in_production', 'shipped', 'completed', 'cancelled'], 'default' => 'pending'],
            'subtotal'          => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'shipping_cost'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total'             => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_number');
        $this->forge->addKey('user_id');
        $this->forge->addKey('payment_status');
        $this->forge->addKey('order_status');

        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('orders', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('orders', true);
    }
}