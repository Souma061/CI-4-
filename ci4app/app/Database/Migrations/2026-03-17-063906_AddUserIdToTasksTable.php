<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTasksTable extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('user_id', 'tasks')) {
            $this->forge->addColumn('tasks', [
                'user_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'id',
                ],
            ]);
        } else {
            $this->db->query('ALTER TABLE `tasks` MODIFY `user_id` INT(11) UNSIGNED NULL');
        }

        if (! $this->foreignKeyExists('tasks', 'fk_user_id')) {
            $this->db->query('ALTER TABLE `tasks` ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `Taskly_users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE');
        }
    }

    public function down()
    {
        if ($this->foreignKeyExists('tasks', 'fk_user_id')) {
            $this->db->query('ALTER TABLE `tasks` DROP FOREIGN KEY `fk_user_id`');
        }

        if ($this->db->fieldExists('user_id', 'tasks')) {
            $this->forge->dropColumn('tasks', 'user_id');
        }
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $result = $this->db->query(
            'SELECT CONSTRAINT_NAME
             FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE()
             AND TABLE_NAME = ?
             AND CONSTRAINT_NAME = ?
             AND CONSTRAINT_TYPE = \'FOREIGN KEY\'',
            [$table, $constraint]
        )->getRowArray();

        return $result !== null;
    }
}
