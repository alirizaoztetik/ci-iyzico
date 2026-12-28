<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProducts extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'product_id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'product_code'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'product_name'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'product_amount'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'product_description' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addPrimaryKey('product_id');
        $this->forge->addUniqueKey('product_code');
        $this->forge->createTable('products');
    }

    public function down(): void
    {
        $this->forge->dropTable('products');
    }
}
