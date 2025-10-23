<?php
// Manual setup script for MAMP
require_once __DIR__ . '/src/config/config.php';
require_once __DIR__ . '/src/classes/Database.php';

echo "🚌 Setting up  Bus Tickets for MAMP...\n\n";

try {
    // Create database directories
    $databaseDir = __DIR__ . '/database';
    $ticketsDir = __DIR__ . '/tickets';

    if (!is_dir($databaseDir)) {
        mkdir($databaseDir, 0777, true);
        echo "✅ Created database directory\n";
    }

    if (!is_dir($ticketsDir)) {
        mkdir($ticketsDir, 0777, true);
        echo "✅ Created tickets directory\n";
    }

    // Initialize database
    echo "📊 Initializing database...\n";
    $db = Database::getInstance();

    // Drop existing tables to ensure clean setup
    $dropTables = [
        'DROP TABLE IF EXISTS bookings;',
        'DROP TABLE IF EXISTS tickets;',
        'DROP TABLE IF EXISTS coupons;',
        'DROP TABLE IF EXISTS trips;',
        'DROP TABLE IF EXISTS users;',
        'DROP TABLE IF EXISTS companies;'
    ];

    foreach ($dropTables as $dropSql) {
        $db->getConnection()->exec($dropSql);
    }
    echo "✅ Dropped existing tables\n";

    // Read and execute schema
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        // Split SQL statements by semicolon
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $db->getConnection()->exec($statement);
            }
        }
        echo "✅ Database schema created\n";
    } else {
        throw new Exception("Schema file not found: $schemaFile");
    }

    // Insert sample data
    $sampleDataFile = __DIR__ . '/database/sample_data.sql';
    if (file_exists($sampleDataFile)) {
        $sql = file_get_contents($sampleDataFile);
        // Split SQL statements by semicolon
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $db->getConnection()->exec($statement);
            }
        }
        echo "✅ Sample data inserted\n";
    } else {
        echo "⚠️  Sample data file not found (optional)\n";
    }

    echo "\n🎉 Setup complete!\n\n";
    echo "🌐 Access the application at: http://localhost:8888/bilet-satin-alma/\n\n";
    echo "🔑 Demo Accounts:\n";
    echo "   Admin:        admin / admin123\n";
    echo "   Company Admin: metro_admin / company123\n";
    echo "   User:         testuser / user123\n\n";
    echo "📋 Make sure MAMP is running with:\n";
    echo "   sudo /Applications/MAMP/bin/start.sh\n\n";

} catch (Exception $e) {
    echo "❌ Setup failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
?>