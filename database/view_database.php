<?php
/**
 * SQLite Database Viewer
 * Access at: http://localhost:8888/bilet-satin-alma/database/view_database.php
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database path
$dbPath = __DIR__ . '/bus_tickets.db';

if (!file_exists($dbPath)) {
    die("Database file not found: $dbPath");
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get all tables
$tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);

// Handle table selection
$selectedTable = $_GET['table'] ?? ($tables[0] ?? null);
$limit = $_GET['limit'] ?? 50;
$offset = $_GET['offset'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQLite Database Viewer - Bus Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        .sidebar {
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar h4 {
            color: #3498db;
            margin-bottom: 20px;
        }
        .table-link {
            display: block;
            padding: 10px 15px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .table-link:hover, .table-link.active {
            background: #3498db;
            color: white;
            transform: translateX(5px);
        }
        .main-content {
            padding: 30px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
        }
        table {
            font-size: 0.9rem;
        }
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
        }
        .query-box {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .pagination-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h4><i class="fas fa-database me-2"></i>Database Tables</h4>
                <div class="mb-3">
                    <small class="text-light"><i class="fas fa-table me-1"></i><?php echo count($tables); ?> Tables</small>
                </div>
                <?php foreach ($tables as $table): ?>
                    <a href="?table=<?php echo urlencode($table); ?>" 
                       class="table-link <?php echo $selectedTable === $table ? 'active' : ''; ?>">
                        <i class="fas fa-table me-2"></i><?php echo htmlspecialchars($table); ?>
                        <?php
                        $count = $db->query("SELECT COUNT(*) FROM " . $table)->fetchColumn();
                        echo "<span class='badge bg-light text-dark float-end'>$count</span>";
                        ?>
                    </a>
                <?php endforeach; ?>
                
                <hr style="border-color: rgba(255,255,255,0.2);">
                
                <a href="/bilet-satin-alma/public/" class="table-link">
                    <i class="fas fa-home me-2"></i>Back to App
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-database me-2"></i>SQLite Database Viewer</h2>
                    <div>
                        <a href="?table=<?php echo urlencode($selectedTable); ?>&action=export" class="btn btn-success">
                            <i class="fas fa-download me-1"></i>Export CSV
                        </a>
                    </div>
                </div>

                <?php if ($selectedTable): ?>
                    <!-- Table Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-label">Table Name</div>
                                <div class="stat-value"><?php echo htmlspecialchars($selectedTable); ?></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-label">Total Rows</div>
                                <div class="stat-value">
                                    <?php echo $db->query("SELECT COUNT(*) FROM " . $selectedTable)->fetchColumn(); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-label">Columns</div>
                                <div class="stat-value">
                                    <?php 
                                    $columns = $db->query("PRAGMA table_info(" . $selectedTable . ")")->fetchAll();
                                    echo count($columns);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-label">Showing</div>
                                <div class="stat-value"><?php echo $limit; ?> rows</div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Structure -->
                    <div class="table-container mb-4">
                        <h5><i class="fas fa-columns me-2"></i>Table Structure</h5>
                        <table class="table table-sm table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Column</th>
                                    <th>Type</th>
                                    <th>Nullable</th>
                                    <th>Default</th>
                                    <th>Primary Key</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($columns as $col): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($col['name']); ?></strong></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($col['type']); ?></span></td>
                                        <td><?php echo $col['notnull'] ? '<span class="badge bg-danger">NOT NULL</span>' : '<span class="badge bg-success">NULL</span>'; ?></td>
                                        <td><?php echo htmlspecialchars($col['dflt_value'] ?? 'None'); ?></td>
                                        <td><?php echo $col['pk'] ? '<i class="fas fa-key text-warning"></i> Yes' : 'No'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Data -->
                    <div class="table-container">
                        <h5><i class="fas fa-table me-2"></i>Table Data</h5>
                        
                        <?php
                        // Fetch data
                        $stmt = $db->prepare("SELECT * FROM " . $selectedTable . " LIMIT :limit OFFSET :offset");
                        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
                        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
                        $stmt->execute();
                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        $totalRows = $db->query("SELECT COUNT(*) FROM " . $selectedTable)->fetchColumn();
                        ?>

                        <?php if (!empty($rows)): ?>
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <?php foreach (array_keys($rows[0]) as $column): ?>
                                            <th><?php echo htmlspecialchars($column); ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $row): ?>
                                        <tr>
                                            <?php foreach ($row as $key => $value): ?>
                                                <td>
                                                    <?php
                                                    // Special formatting
                                                    if ($key === 'password') {
                                                        echo '<span class="badge bg-secondary">••••••••</span>';
                                                    } elseif ($key === 'status') {
                                                        $badgeClass = $value === 'active' ? 'success' : 'secondary';
                                                        echo "<span class='badge bg-$badgeClass'>$value</span>";
                                                    } elseif (in_array($key, ['created_at', 'updated_at', 'purchase_date'])) {
                                                        echo '<small>' . htmlspecialchars($value) . '</small>';
                                                    } elseif ($key === 'credit' || strpos($key, 'price') !== false) {
                                                        echo '<strong>$' . number_format((float)$value, 2) . '</strong>';
                                                    } else {
                                                        echo htmlspecialchars($value ?? 'NULL');
                                                    }
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div class="pagination-info">
                                <div>
                                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $totalRows); ?> of <?php echo $totalRows; ?> rows
                                </div>
                                <div class="btn-group">
                                    <?php if ($offset > 0): ?>
                                        <a href="?table=<?php echo urlencode($selectedTable); ?>&offset=<?php echo max(0, $offset - $limit); ?>&limit=<?php echo $limit; ?>" 
                                           class="btn btn-primary">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($offset + $limit < $totalRows): ?>
                                        <a href="?table=<?php echo urlencode($selectedTable); ?>&offset=<?php echo $offset + $limit; ?>&limit=<?php echo $limit; ?>" 
                                           class="btn btn-primary">
                                            Next <i class="fas fa-chevron-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>No data found in this table.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Foreign Keys -->
                    <?php
                    $foreignKeys = $db->query("PRAGMA foreign_key_list(" . $selectedTable . ")")->fetchAll();
                    if (!empty($foreignKeys)):
                    ?>
                    <div class="table-container mt-4">
                        <h5><i class="fas fa-link me-2"></i>Foreign Key Relationships</h5>
                        <table class="table table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Column</th>
                                    <th>References</th>
                                    <th>On Update</th>
                                    <th>On Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($foreignKeys as $fk): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($fk['from']); ?></strong></td>
                                        <td>
                                            <a href="?table=<?php echo urlencode($fk['table']); ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($fk['table'] . '.' . $fk['to']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($fk['on_update']); ?></td>
                                        <td><?php echo htmlspecialchars($fk['on_delete']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>Please select a table from the sidebar.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
