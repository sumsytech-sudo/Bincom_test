<?php
require_once "../config/database.php";

// Get some statistics
$pu_count_sql = "SELECT COUNT(*) as count FROM polling_unit WHERE polling_unit_id > 0";
$pu_count_stmt = $pdo->prepare($pu_count_sql);
$pu_count_stmt->execute();
$pu_count = $pu_count_stmt->fetch(PDO::FETCH_ASSOC)['count'];

$lga_count_sql = "SELECT COUNT(*) as count FROM lga WHERE state_id = 25";
$lga_count_stmt = $pdo->prepare($lga_count_sql);
$lga_count_stmt->execute();
$lga_count = $lga_count_stmt->fetch(PDO::FETCH_ASSOC)['count'];

$results_count_sql = "SELECT COUNT(*) as count FROM announced_pu_results";
$results_count_stmt = $pdo->prepare($results_count_sql);
$results_count_stmt->execute();
$results_count = $results_count_stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Election Results Management System - Delta State</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 10px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: clamp(24px, 5vw, 32px);
        }

        header p {
            color: #666;
            font-size: clamp(14px, 3vw, 16px);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #667eea;
            font-size: clamp(12px, 2vw, 14px);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .stat-card .number {
            color: #333;
            font-size: clamp(24px, 6vw, 36px);
            font-weight: bold;
        }

        .menu-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .menu-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .menu-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
        }

        .menu-header h2 {
            font-size: clamp(16px, 4vw, 20px);
            margin-bottom: 5px;
        }

        .menu-header p {
            font-size: clamp(12px, 2.5vw, 14px);
            opacity: 0.9;
        }

        .menu-body {
            padding: 15px;
        }

        .menu-body p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        .menu-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            transition: background-color 0.3s ease;
            font-weight: 500;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        a:hover {
            background-color: #764ba2;
        }

        .secondary-btn {
            background-color: #f0f0f0;
            color: #333;
            border: 2px solid #667eea;
        }

        .secondary-btn:hover {
            background-color: #667eea;
            color: white;
        }

        footer {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: #666;
            margin-top: 20px;
            font-size: clamp(12px, 2.5vw, 14px);
        }

        @media (max-width: 480px) {
            header {
                padding: 15px;
                margin-bottom: 15px;
            }

            .stats {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 10px;
                margin-bottom: 15px;
            }

            .stat-card {
                padding: 12px;
            }

            .menu-section {
                gap: 12px;
            }

            .menu-header {
                padding: 12px;
            }

            .menu-body {
                padding: 12px;
            }

            a {
                padding: 12px 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>Election Results Management System</h1>
            <p>Delta State Polling Unit Results Tracking</p>
        </header>

        <div class="stats">
            <div class="stat-card">
                <h3>Polling Units</h3>
                <div class="number"><?= $pu_count ?></div>
            </div>
            <div class="stat-card">
                <h3>Local Government Areas</h3>
                <div class="number"><?= $lga_count ?></div>
            </div>
            <div class="stat-card">
                <h3>Results Entered</h3>
                <div class="number"><?= $results_count ?></div>
            </div>
        </div>

        <div class="menu-section">
            <!-- View Results -->
            <div class="menu-card">
                <div class="menu-header">
                    <h2>📊 View Results</h2>
                    <p>Query election results by location</p>
                </div>
                <div class="menu-body">
                    <p>Browse and analyze polling unit results by different criteria.</p>
                    <div class="menu-links">
                        <a href="polling_unit_results.php">View Polling Unit Results</a>
                        <a href="lga_results.php" class="secondary-btn">View LGA Results</a>
                        <a href="lga_totals.php" class="secondary-btn">View LGA Totals</a>
                    </div>
                </div>
            </div>

            <!-- Enter Results -->
            <div class="menu-card">
                <div class="menu-header">
                    <h2>📝 Enter Results</h2>
                    <p>Add new polling unit results</p>
                </div>
                <div class="menu-body">
                    <p>Enter election results for a new polling unit. All party scores will be saved together.</p>
                    <div class="menu-links">
                        <a href="add_polling_unit_results.php">Add Polling Unit Results</a>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="menu-card">
                <div class="menu-header">
                    <h2>ℹ️ System Information</h2>
                    <p>Database and system details</p>
                </div>
                <div class="menu-body">
                    <p><strong>State:</strong> Delta<br>
                        <strong>Total LGAs:</strong> <?= $lga_count ?><br>
                        <strong>Total Polling Units:</strong> <?= $pu_count ?><br>
                        <strong>Results Stored:</strong> <?= $results_count ?> records
                    </p>
                </div>
            </div>
        </div>

        <footer>
            <p>&copy; 2024 Election Results Management System. All rights reserved.</p>
        </footer>
    </div>
</body>

</html>