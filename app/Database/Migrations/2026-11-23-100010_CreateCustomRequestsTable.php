<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCustomRequestsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'request_number'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'description'      => ['type' => 'TEXT'],
            'length_cm'        => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'width_cm'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'height_cm'        => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'estimated_budget' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'reference_image'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'contact_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'contact_phone'    => ['type' => 'VARCHAR', 'constraint' => 20],
            'contact_email'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'city'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'status'           => ['type' => 'ENUM', 'constraint' => ['submitted', 'reviewing', 'quoted', 'accepted', 'in_production', 'completed', 'rejected', 'cancelled'], 'default' => 'submitted'],
            'quoted_price'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'admin_note'       => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('request_number');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');

        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('custom_requests', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('custom_requests', true);
    }
}