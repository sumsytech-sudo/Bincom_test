<?php
require_once "../config/database.php";

$results = [];
$error = "";
$selected_lga_id = "";

if (isset($_GET['lga_id'])) {
    $lga_id = trim($_GET['lga_id']);

    if ($lga_id !== "") {
        $sql = "SELECT lga_id, lga_name, party_abbreviation, party_score FROM announced_pu_results apr
                INNER JOIN lga l ON apr.lga_id = l.lga_id WHERE l.lga_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$lga_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$results) {
            $error = "No results found for this LGA.";
        }
        $selected_lga_id = $lga_id;
    } else {
        $error = "Please enter an LGA ID.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LGA Results</title>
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

        .subtitle {
            color: #666;
            margin-bottom: 20px;
            font-size: clamp(13px, 2.5vw, 15px);
        }

        .form-group {
            background: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        input[type="text"] {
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
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .error {
            color: #d32f2f;
            padding: 12px;
            background-color: #ffebee;
            border-radius: 4px;
            border-left: 4px solid #d32f2f;
            margin-bottom: 15px;
            font-size: clamp(13px, 2.5vw, 14px);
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

            input[type="text"] {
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
    <div class="container">
        <h1>View LGA Results</h1>
        <p class="subtitle">Search results by LGA ID (Delta State)</p>
        <div class="form-group">
            <form action="" method="get">
                <label>LGA ID:</label>
                <input type="text" name="lga_id" required>
                <button type="submit">View Result</button>
            </form>
        </div>

        <?php if ($error): ?>
            <p class="error">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <?php if ($results): ?>
            <h2>Results for LGA ID:
                <?= htmlspecialchars($selected_lga_id) ?>
            </h2>
            <table>
                <tr>
                    <th>LGA ID</th>
                    <th>LGA Name</th>
                    <th>Party</th>
                    <th>Score</th>
                </tr>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($row['lga_id']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['lga_name']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['party_abbreviation']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['party_score']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>

</html>