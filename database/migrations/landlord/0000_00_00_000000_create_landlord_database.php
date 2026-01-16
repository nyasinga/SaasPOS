<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Create the landlord database if it doesn't exist.
     */
    public function up(): void
    {
        // Get database connection without specifying database name
        $host = config('database.connections.landlord.host', '127.0.0.1');
        $port = config('database.connections.landlord.port', '3306');
        $username = config('database.connections.landlord.username', 'root');
        $password = config('database.connections.landlord.password', '');
        $databaseName = config('database.connections.landlord.database', 'lims_landlord');

        try {
            // Connect without database to create it
            $pdo = new PDO(
                "mysql:host={$host};port={$port}",
                $username,
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            // Create database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            echo "Database '{$databaseName}' created successfully!\n";
        } catch (\PDOException $e) {
            echo "Error creating database: " . $e->getMessage() . "\n";
            echo "Please create the database manually using:\n";
            echo "CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
            throw $e;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't drop database in down migration for safety
    }
};

