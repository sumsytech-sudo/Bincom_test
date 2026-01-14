<?php
require_once "../config/database.php";

$error = "";
$success = "";
$polling_units = [];
$parties = [];
$selected_pu_id = "";

// Fetch all polling units for the state
$pu_sql = "SELECT pu.polling_unit_id, pu.polling_unit_name, pu.polling_unit_number, l.lga_name 
           FROM polling_unit pu
           INNER JOIN lga l ON pu.lga_id = l.lga_id
           WHERE l.state_id = 25 AND pu.polling_unit_id > 0
           ORDER BY l.lga_name, pu.polling_unit_name";
$pu_stmt = $pdo->prepare($pu_sql);
$pu_stmt->execute();
$polling_units = $pu_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all parties
$party_sql = "SELECT partyid, partyname FROM party ORDER BY partyname";
$party_stmt = $pdo->prepare($party_sql);
$party_stmt->execute();
$parties = $party_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $polling_unit_id = trim($_POST['polling_unit_id'] ?? '');
    $entered_by_user = trim($_POST['entered_by_user'] ?? '');
    $user_ip = $_SERVER['REMOTE_ADDR'];

    if ($polling_unit_id === '') {
        $error = "Please select a polling unit.";
    } elseif ($entered_by_user === '') {
        $error = "Please enter your name.";
    } else {
        // Check if polling unit already has results
        $check_sql = "SELECT COUNT(*) as count FROM announced_pu_results WHERE polling_unit_uniqueid = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$polling_unit_id]);
        $check_result = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($check_result['count'] > 0) {
            $error = "Results for this polling unit have already been entered. Please select another polling unit.";
        } else {
            // Validate that at least one party has a score
            $has_score = false;
            foreach ($parties as $party) {
                $party_id = $party['partyid'];
                $score = trim($_POST["party_score_$party_id"] ?? '');
                if ($score !== '' && $score !== '0') {
                    $has_score = true;
                    break;
                }
            }

            if (!$has_score) {
                $error = "Please enter at least one party score.";
            } else {
                // Begin transaction
                try {
                    $pdo->beginTransaction();

                    // Insert results for each party
                    $insert_sql = "INSERT INTO announced_pu_results 
                                   (polling_unit_uniqueid, party_abbreviation, party_score, entered_by_user, date_entered, user_ip_address)
                                   VALUES (?, ?, ?, ?, NOW(), ?)";
                    $insert_stmt = $pdo->prepare($insert_sql);

                    $inserted_count = 0;
                    foreach ($parties as $party) {
                        $party_id = $party['partyid'];
                        $score = trim($_POST["party_score_$party_id"] ?? '');

                        // Only insert if score is provided and greater than 0
                        if ($score !== '' && intval($score) >= 0) {
                            $insert_stmt->execute([
                                $polling_unit_id,
                                $party_id,
                                intval($score),
                                $entered_by_user,
                                $user_ip
                            ]);
                            $inserted_count++;
                        }
                    }

                    $pdo->commit();
                    $success = "Results for polling unit successfully saved! ($inserted_count party results recorded)";
                    $selected_pu_id = ""; // Reset the form

                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = "Error saving results: " . $e->getMessage();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Polling Unit Results</title>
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

        select,
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        select:focus,
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        .parties-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #e0e0e0;
        }

        .parties-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: clamp(16px, 4vw, 20px);
        }

        .party-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 12px;
            padding: 12px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }

        .party-row label {
            margin-bottom: 5px;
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
            margin-top: 10px;
        }

        button:hover {
            background-color: #764ba2;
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

        .success {
            color: #388e3c;
            padding: 12px;
            background-color: #e8f5e9;
            border-radius: 4px;
            border-left: 4px solid #388e3c;
            margin-bottom: 15px;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        .info {
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 12px;
            border-left: 4px solid #1565c0;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: clamp(13px, 2.5vw, 14px);
        }

        .required {
            color: #d32f2f;
        }

        @media (max-width: 768px) {
            nav li {
                flex: 0 1 calc(50% - 8px);
                min-width: auto;
            }

            .form-group {
                padding: 12px;
            }

            .party-row {
                grid-template-columns: 1fr;
                gap: 8px;
                padding: 10px;
            }

            .parties-section {
                margin-top: 12px;
                padding-top: 12px;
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

            select,
            input[type="text"],
            input[type="number"] {
                font-size: 16px;
            }

            button {
                padding: 12px 15px;
            }

            .party-row {
                grid-template-columns: 1fr;
                gap: 8px;
                margin-bottom: 10px;
                padding: 10px;
            }

            .parties-section {
                margin-top: 10px;
                padding-top: 10px;
            }

            .parties-section h3 {
                margin-bottom: 10px;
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
        <h1>Add Polling Unit Results</h1>
        <p class="subtitle">Enter election results for all parties in a new polling unit</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <!-- Polling Unit Selection -->
            <div class="form-group">
                <label for="polling_unit_id">
                    Select Polling Unit <span class="required">*</span>
                </label>
                <select name="polling_unit_id" id="polling_unit_id" required>
                    <option value="">-- Select a Polling Unit --</option>
                    <?php
                    $current_lga = '';
                    foreach ($polling_units as $pu):
                        if ($current_lga !== $pu['lga_name']) {
                            if ($current_lga !== '')
                                echo '</optgroup>';
                            echo '<optgroup label="' . htmlspecialchars($pu['lga_name']) . '">';
                            $current_lga = $pu['lga_name'];
                        }
                        ?>
                        <option value="<?= htmlspecialchars($pu['polling_unit_id']) ?>"
                            <?= ($selected_pu_id == $pu['polling_unit_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pu['polling_unit_number'] . ' - ' . $pu['polling_unit_name']) ?>
                        </option>
                        <?php
                    endforeach;
                    if ($current_lga !== '')
                        echo '</optgroup>';
                    ?>
                </select>
            </div>

            <!-- User Name -->
            <div class="form-group">
                <label for="entered_by_user">
                    Your Name <span class="required">*</span>
                </label>
                <input type="text" name="entered_by_user" id="entered_by_user" placeholder="Enter your name" required>
            </div>

            <div class="info">
                <strong>Note:</strong> Enter vote scores for each party. Leave blank or enter 0 for parties with no
                votes.
            </div>

            <!-- Parties Section -->
            <div class="parties-section">
                <h3>Party Vote Scores</h3>
                <div class="party-row" style="background-color: #e3f2fd; font-weight: bold;">
                    <div>Party</div>
                    <div>Votes</div>
                </div>
                <?php foreach ($parties as $party): ?>
                    <div class="party-row">
                        <label><?= htmlspecialchars($party['partyname']) ?></label>
                        <input type="number" name="party_score_<?= htmlspecialchars($party['partyid']) ?>" min="0"
                            placeholder="Enter vote count" value="0">
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit">Save Polling Unit Results</button>
        </form>
    </div>
</body>

</html>