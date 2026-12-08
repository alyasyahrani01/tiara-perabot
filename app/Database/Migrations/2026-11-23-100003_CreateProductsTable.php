<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'                => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug'                => ['type' => 'VARCHAR', 'constraint' => 170],
            'description'         => ['type' => 'TEXT', 'null' => true],
            'main_image'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'material'            => ['type' => 'TEXT', 'null' => true],
            'production_estimate' => ['type' => 'TEXT', 'null' => true],
            'warranty'            => ['type' => 'TEXT', 'null' => true],
            'is_featured'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('category_id');
        $this->forge->addKey(['is_active', 'is_featured']);

        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('products', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
    }
}