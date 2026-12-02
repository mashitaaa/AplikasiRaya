<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEvents extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INT', 'unsigned' => true],
            'category_id'  => ['type' => 'INT', 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'city'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'start_at'     => ['type' => 'DATETIME'],
            'end_at'       => ['type' => 'DATETIME', 'null' => true],
            'banner'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'], // draft|published|finished|cancelled
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'    => ['type' => 'INT', 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 80],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'sold'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 5],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_types');
    }

    public function down()
    {
        $this->forge->dropTable('ticket_types');
        $this->forge->dropTable('events');
    }
}
