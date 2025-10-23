<?php
// Check database status
$dbStatus = '❌ Not Connected';
$dbStats = [];

try {
    require_once __DIR__ . '/src/config/config.php';
    require_once __DIR__ . '/src/classes/Database.php';

    $db = Database::getInstance();
    $pdo = $db->getConnection();

    // Check if tables exist
    $tables = ['users', 'companies', 'trips', 'tickets', 'coupons'];
    $existingTables = 0;

    foreach ($tables as $table) {
        $result = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if ($result && $result->fetch()) {
            $existingTables++;
        }
    }

    if ($existingTables === count($tables)) {
        $dbStatus = '✅ Connected & Ready';

        // Get some stats
        $userCount = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
        $tripCount = $pdo->query("SELECT COUNT(*) as count FROM trips")->fetch()['count'];
        $ticketCount = $pdo->query("SELECT COUNT(*) as count FROM tickets WHERE status = 'active'")->fetch()['count'];

        $dbStats = [
            'users' => $userCount,
            'trips' => $tripCount,
            'active_tickets' => $ticketCount
        ];
    } else {
        $dbStatus = '⚠️ Database needs setup';
    }
} catch (Exception $e) {
    $dbStatus = '❌ Connection Error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Tickets - Multi-User Bus Ticket Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .login-btn-top {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        .login-icon-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid #667eea;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-size: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            text-decoration: none;
        }
        .login-icon-btn:hover {
            background: #667eea;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        .login-tooltip {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .login-btn-top:hover .login-tooltip {
            opacity: 1;
        }
        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 600px;
            width: 100%;
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .feature-list {
            text-align: left;
            margin: 20px 0;
        }
        .feature-list li {
            margin: 8px 0;
            padding: 5px 0;
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .stat-card {
            background: rgba(102, 126, 234, 0.1);
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Login Button in Top Right Corner -->
    <div class="login-btn-top">
        <span class="login-tooltip">Click to Login</span>
        <a href="/bilet-satin-alma/public/login" class="login-icon-btn" title="Login to System">
            <i class="fas fa-user"></i>
        </a>
    </div>

    <div class="container">
        <div class="welcome-card p-5 text-center">
            <h1 class="mb-4">
                🚌 <span class="text-primary">Bus Tickets</span>
            </h1>
            <p class="lead text-muted mb-4">
                A complete multi-user bus ticket purchasing platform built with PHP, SQLite, and Bootstrap
            </p>

            <!-- Database Status -->
            <div class="mb-4">
                <h5 class="text-dark mb-3">📊 System Status</h5>
                <span class="badge status-badge <?php echo strpos($dbStatus, '✅') === 0 ? 'bg-success' : (strpos($dbStatus, '⚠️') === 0 ? 'bg-warning' : 'bg-danger'); ?>">
                    <?php echo $dbStatus; ?>
                </span>

                <?php if (!empty($dbStats)): ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $dbStats['users']; ?></div>
                        <div class="stat-label">Users</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $dbStats['trips']; ?></div>
                        <div class="stat-label">Trips</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $dbStats['active_tickets']; ?></div>
                        <div class="stat-label">Active Tickets</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <h5 class="text-dark mb-3">🔑 Demo Accounts</h5>
                <div class="row text-start">
                    <div class="col-md-4">
                        <strong>Admin:</strong><br>
                        admin / admin123
                    </div>
                    <div class="col-md-4">
                        <strong>Company Admin:</strong><br>
                        metro_admin / company123
                    </div>
                    <div class="col-md-4">
                        <strong>User:</strong><br>
                        testuser / user123
                    </div>
                </div>
            </div>

            <div class="d-grid gap-3 d-md-flex justify-content-center">
                <a href="/bilet-satin-alma/public/" class="btn btn-primary btn-lg">
                    🚀 Launch Application
                </a>
                <a href="/bilet-satin-alma/public/login" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
                <a href="/bilet-satin-alma/public/register" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Register
                </a>
            </div>

            <div class="mt-4 text-muted small">
                <p>Built with: PHP 8.1 • SQLite • Bootstrap 5 • Docker Ready</p>
                <p>Running on: MAMP Server • Last updated: <?php echo date('M j, Y'); ?></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>