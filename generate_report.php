<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Generate Payroll Report</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e6f0ff;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        button {
            background: #003366;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #002244;
        }

        select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Generate Payroll Report</h2>
        <form id="reportForm" method="GET" action="report.php" target="_blank">
            <label><b>Select Payroll Period:</b></label>
            <select id="periodFilter" name="period" required>
                <option value="">-- Select Period --</option>
                <?php
                $periods = $conn->query("SELECT DISTINCT period_from, period_to FROM payroll ORDER BY period_from DESC");
                while ($p = $periods->fetch_assoc()) {
                    $start = $p['period_from'];
                    $end = $p['period_to'];
                    $value = $start . '|' . $end;
                    echo "<option value='$value'>" . date("d-M-Y", strtotime($start)) . " to " . date("d-M-Y", strtotime($end)) . "</option>";
                }
                ?>
            </select>
            <button type="submit">Generate Report</button>
        </form>
    </div>

    <script>
        const reportForm = document.getElementById('reportForm');
        reportForm.addEventListener('submit', function(e) {
            const selectedPeriod = document.getElementById('periodFilter').value;
            if (!selectedPeriod) {
                e.preventDefault();
                alert('Please select a payroll period first!');
            }
        });
    </script>

</body>

</html>