<?php
$db = new PDO('sqlite:database/bus_tickets.db');
$result = $db->query('PRAGMA table_info(trips)')->fetchAll(PDO::FETCH_ASSOC);
echo "Trips table columns:\n";
foreach ($result as $col) {
    echo $col['name'] . ' (' . $col['type'] . ') - ' . ($col['notnull'] ? 'NOT NULL' : 'NULL') . "\n";
}
?>
