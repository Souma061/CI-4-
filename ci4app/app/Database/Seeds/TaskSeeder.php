<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['title' => 'Connect to MySQL', 'completed' => 1],
            ['title' => 'Run first migration', 'completed' => 1],
            ['title' => 'Build enterprise backend', 'completed' => 0],
        ];

        // Using Query Builder to insert
        $this->db->table('tasks')->insertBatch($data);
    }
}
