<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DatabaseCreateCommand extends Command
{
    protected $signature = 'db:create';
    protected $description = 'Create a new MySQL database based on the .env file';

    public function handle()
    {
        $dbName = config('database.connections.mysql.database');
        if (!$dbName) {
            return $this->error('Nama database tidak ditemukan di .env!');
        }

        try {
            $pdo = new \PDO(
                sprintf("mysql:host=%s;port=%d", config('database.connections.mysql.host'), config('database.connections.mysql.port')),
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password')
            );
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`");
            $this->info("Database '$dbName' berhasil dibuat atau sudah ada.");
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}