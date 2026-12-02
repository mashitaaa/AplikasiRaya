<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrders extends Migration
{
    public function up()
    {
        // Pesanan (header)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'event_id'    => ['type' => 'INT', 'unsigned' => true],
            'buyer_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'buyer_email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'buyer_phone' => ['type' => 'VARCHAR', 'constraint' => 20],
            'subtotal'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'service_fee' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'], // pending|paid|expired|cancelled
            'expires_at'  => ['type' => 'DATETIME', 'null' => true],
            'paid_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders');

        // Detail pesanan
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'       => ['type' => 'INT', 'unsigned' => true],
            'ticket_type_id' => ['type' => 'INT', 'unsigned' => true],
            'qty'            => ['type' => 'INT', 'unsigned' => true],
            'price'          => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'       => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_type_id', 'ticket_types', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('order_items');

        // Pembayaran
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'   => ['type' => 'INT', 'unsigned' => true],
            'method'     => ['type' => 'VARCHAR', 'constraint' => 30], // va_bca|va_mandiri|qris|ewallet|transfer
            'reference'  => ['type' => 'VARCHAR', 'constraint' => 60],
            'pay_code'   => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'amount'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'], // pending|success|failed|expired
            'paid_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('reference');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments');

        // E-ticket (satu baris per kursi/peserta)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 40],
            'order_id'       => ['type' => 'INT', 'unsigned' => true],
            'event_id'       => ['type' => 'INT', 'unsigned' => true],
            'ticket_type_id' => ['type' => 'INT', 'unsigned' => true],
            'holder_name'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'valid'], // valid|used|cancelled
            'checked_in_at'  => ['type' => 'DATETIME', 'null' => true],
            'checked_in_by'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('ticket_type_id', 'ticket_types', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('tickets');
    }

    public function down()
    {
        $this->forge->dropTable('tickets');
        $this->forge->dropTable('payments');
        $this->forge->dropTable('order_items');
        $this->forge->dropTable('orders');
    }
}
