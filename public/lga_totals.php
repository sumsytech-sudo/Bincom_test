<?php
require_once "../config/database.php";

$results = [];
$error = "";
$selected_lga_id = "";
$selected_lga_name = "";

// Fetch all LGAs
$lga_sql = "SELECT lga_id, lga_name FROM lga WHERE state_id = 25 ORDER BY lga_name";
$lga_stmt = $pdo->prepare($lga_sql);
$lga_stmt->execute();
$lgas = $lga_stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['lga_id'])) {
    $selected_lga_id = trim($_GET['lga_id']);

    if ($selected_lga_id !== "") {
        // Query to sum all polling unit results for the selected LGA
        $sql = "SELECT 
                    apr.party_abbreviation, 
                    SUM(apr.party_score) as total_score
                FROM announced_pu_results apr
                INNER JOIN polling_unit pu ON apr.polling_unit_uniqueid = pu.polling_unit_id
                INNER JOIN lga l ON pu.lga_id = l.lga_id
                WHERE l.lga_id = ?
                GROUP BY apr.party_abbreviation
                ORDER BY total_score DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$selected_lga_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$results) {
            $error = "No results found for this LGA.";
        } else {
            // Get the LGA name
            $name_sql = "SELECT lga_name FROM lga WHERE lga_id = ?";
            $name_stmt = $pdo->prepare($name_sql);
            $name_stmt->execute([$selected_lga_id]);
            $lga_data = $name_stmt->fetch(PDO::FETCH_ASSOC);
            if ($lga_data) {
                $selected_lga_name = $lga_data['lga_name'];
            }
        }
    } else {
        $error = "Please select an LGA.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LGA Total Results</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f5f5;
        }

        nav {
            background-color: #667eea;
            padding: 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        nav ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        nav li {
            flex: 1;
            min-width: 80px;
        }

        nav a {
            display: block;
            padding: 12px 10px;
            color: white;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.3s;
            font-size: clamp(12px, 2.5vw, 14px);
        }

        nav a:hover {
            background-color: #764ba2;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 10px;
        }

        h1 {
            color: #333;
            margin-top: 15px;
            margin-bottom: 10px;
            font-size: clamp(20px, 5vw, 28px);
        }

        .form-group {
            background: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            background-color: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: clamp(13px, 2.5vw, 14px);
            width: 100%;
            margin-top: 5px;
        }

        button:hover {
            background-color: #764ba2;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
            margin-top: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            font-size: clamp(12px, 2vw, 14px);
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #667eea;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f0f0f0;
        }

        .error {
            color: #d32f2f;
            margin-top: 15px;
            padding: 10px;
            background-color: #ffebee;
            border-radius: 4px;
            border-left: 4px solid #d32f2f;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        .success {
            color: #388e3c;
            margin-top: 15px;
            padding: 10px;
            background-color: #e8f5e9;
            border-radius: 4px;
            border-left: 4px solid #388e3c;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        .total-row {
            font-weight: bold;
            background-color: #e3f2fd;
        }

        @media (max-width: 768px) {
            nav li {
                flex: 0 1 calc(50% - 8px);
                min-width: auto;
            }

            .form-group {
                padding: 12px;
            }

            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 8px;
            }
        }

        @media (max-width: 480px) {
            nav li {
                flex: 0 1 calc(50% - 5px);
            }

            nav a {
                padding: 10px 5px;
            }

            .container {
                padding: 0 8px;
            }

            h1 {
                margin-top: 10px;
            }

            .form-group {
                padding: 12px;
                margin-bottom: 12px;
            }

            select {
                font-size: 16px;
            }

            button {
                padding: 12px 15px;
            }

            table {
                font-size: 11px;
                margin-top: 12px;
            }

            th,
            td {
                padding: 6px;
            }
        }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="polling_unit_results.php">Polling Unit Results</a></li>
            <li><a href="lga_results.php">LGA Results</a></li>
            <li><a href="lga_totals.php">LGA Totals</a></li>
            <li><a href="add_polling_unit_results.php">Add Results</a></li>
        </ul>
    </nav>
    <h1>LGA Total Results Summary</h1>
    <p style="text-align: center; color: #666;">View summed polling unit results by Local Government Area</p>

    <form action="" method="get">
        <div class="form-group">
            <label for="lga_id">Select Local Government Area:</label>
            <select name="lga_id" id="lga_id" required>
                <option value="">-- Select LGA --</option>
                <?php foreach ($lgas as $lga): ?>
                    <option value="<?= htmlspecialchars($lga['lga_id']) ?>" <?= ($selected_lga_id == $lga['lga_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lga['lga_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">View Results</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($results): ?>
        <div class="success">
            <strong>Results for <?= htmlspecialchars($selected_lga_name) ?> - Summary of all Polling Units</strong>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Party Abbreviation</th>
                    <th>Total Score</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                foreach ($results as $row):
                    $grand_total += $row['total_score'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['party_abbreviation']) ?></td>
                        <td><?= number_format($row['total_score']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td>GRAND TOTAL</td>
                    <td><?= number_format($grand_total) ?></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
    </div>
</body>

</html>