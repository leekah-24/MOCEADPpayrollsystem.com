<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

function num($val)
{
    return isset($val) && is_numeric($val) ? $val : 0;
}
function getEmployees($conn)
{
    return $conn->query("SELECT * FROM employees WHERE status='Active'");
}

// Save or Update Payroll
if (isset($_POST['save']) || isset($_POST['update'])) {
    $id = $_POST['id'] ?? '';
    $employee_id = $_POST['employee_id'];
    $period_from = $_POST['period_from'];
    $period_to   = $_POST['period_to'];
    $name        = $_POST['name'];
    $designation = $_POST['designation'];

    $days_work = num($_POST['days_work']);
    $days_absent = num($_POST['days_absent']);
    $basic_rate = num($_POST['basic_rate']);
    $allowance_rate = num($_POST['allowance_rate']);
    $regular_holiday = num($_POST['regular_holiday']);
    $special_holiday = num($_POST['special_holiday']);
    $overtime = num($_POST['overtime']);
    $incentives = num($_POST['incentives']);
    $addons = num($_POST['addons']);
    $boarding = num($_POST['boarding']);
    $sss = num($_POST['sss']);
    $philhealth = num($_POST['philhealth']);
    $pagibig = num($_POST['pagibig']);
    $cash_advance = num($_POST['cash_advance']);
    $loan_sss = num($_POST['loan_sss']);
    $loan_pagibig = num($_POST['loan_pagibig']);
    $mp2 = num($_POST['mp2']);

    $total_salary = $days_work * $basic_rate;
    $total_allowance = $days_work * $allowance_rate;
    $absence_deduction = ($basic_rate + $allowance_rate) * $days_absent;
    $gross_pay = $total_salary + $total_allowance + $regular_holiday + $special_holiday + $overtime + $incentives;
    $total_deductions = $absence_deduction + $sss + $philhealth + $pagibig + $cash_advance + $loan_sss + $loan_pagibig + $mp2;
    $net_pay = $gross_pay - $total_deductions;
    $bank_amount = $net_pay + $addons + $boarding;

    if (isset($_POST['save'])) {
        $check = $conn->query("SELECT * FROM payroll WHERE employee_id='$employee_id' AND period_from='$period_from' AND period_to='$period_to'");
        if ($check->num_rows > 0) {
            echo "<script>alert('Payroll already exists!');</script>";
        } else {
            $conn->query("INSERT INTO payroll (
                employee_id, period_from, period_to, name, designation,
                days_work, days_absent, basic_rate, total_salary, allowance_rate, total_allowance,
                regular_holiday, special_holiday, overtime, incentives,
                addons, boarding_allowance, gross_pay, absence_deduction,
                sss, philhealth, pagibig, cash_advance,
                loan_sss, loan_pagibig, mp2,
                total_deductions, net_pay, bank_amount
            ) VALUES (
                '$employee_id', '$period_from', '$period_to', '$name', '$designation',
                '$days_work', '$days_absent', '$basic_rate', '$total_salary', '$allowance_rate', '$total_allowance',
                '$regular_holiday', '$special_holiday', '$overtime', '$incentives',
                '$addons', '$boarding', '$gross_pay', '$absence_deduction',
                '$sss', '$philhealth', '$pagibig', '$cash_advance',
                '$loan_sss', '$loan_pagibig', '$mp2',
                '$total_deductions', '$net_pay', '$bank_amount'
            )");
            header("Location: payroll.php");
            exit();
        }
    }

    if (isset($_POST['update'])) {
        $conn->query("UPDATE payroll SET
            employee_id='$employee_id',
            period_from='$period_from',
            period_to='$period_to',
            name='$name',
            designation='$designation',
            days_work='$days_work',
            days_absent='$days_absent',
            basic_rate='$basic_rate',
            total_salary='$total_salary',
            allowance_rate='$allowance_rate',
            total_allowance='$total_allowance',
            regular_holiday='$regular_holiday',
            special_holiday='$special_holiday',
            overtime='$overtime',
            incentives='$incentives',
            addons='$addons',
            boarding_allowance='$boarding',
            gross_pay='$gross_pay',
            absence_deduction='$absence_deduction',
            sss='$sss',
            philhealth='$philhealth',
            pagibig='$pagibig',
            cash_advance='$cash_advance',
            loan_sss='$loan_sss',
            loan_pagibig='$loan_pagibig',
            mp2='$mp2',
            total_deductions='$total_deductions',
            net_pay='$net_pay',
            bank_amount='$bank_amount'
            WHERE id=$id
        ");
        header("Location: payroll.php");
        exit();
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM payroll WHERE id=$id");
    header("Location: payroll.php");
    exit();
}

// EDIT FETCH
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM payroll WHERE id=$id");
    $editData = $result->fetch_assoc();
}

// FILTER BY PERIOD (if selected)
$filterSQL = "";
if (isset($_GET['period']) && $_GET['period'] != "") {
    list($start, $end) = explode('|', $_GET['period']);
    $filterSQL = "WHERE period_from='$start' AND period_to='$end'";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payroll - MOCEADP</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        /* Blue theme & floating input styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #e6f0ff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #003366;
            text-align: center;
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

        input,
        select {
            width: 100%;
            padding: 12px 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
        }

        input:focus,
        select:focus {
            border-color: #003366;
            outline: none;
            box-shadow: 0 0 5px #003366;
        }

        .floating-label {
            position: relative;
            margin-bottom: 20px;
            margin-right: 20px;
            margin-top: 20px;
        }

        .floating-label input,
        .floating-label select {
            width: 100%;
            padding: 12px 12px;
        }

        .floating-label label {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #999;
            transition: 0.3s;
            pointer-events: none;
        }

        .floating-label input:focus+label,
        .floating-label input:not(:placeholder-shown)+label,
        .floating-label select:focus+label,
        .floating-label select:not([value=""])+label {
            top: -10px;
            left: 10px;
            font-size: 12px;
            color: #ffff;
            padding: 0 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #081a3a;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 700px;
            max-height: 90%;
            overflow-y: auto;
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            color: #aa0e0e;
            ;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        #errorModal .modal-content button {
            background: #fff;
            color: #8b0000;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        #errorModal .modal-content button:hover {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Payroll Module</h2>
        <!-- PERIOD FILTER & GENERATE REPORT -->
        <div style="margin-bottom: 15px;">
            <label><b>Select Payroll Period:</b></label>
            <select id="periodFilter">
                <option value="all">-- All Periods --</option>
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

            <form id="reportForm" method="GET" action="report.php" target="_blank" style="display:inline-block; margin-left: 10px;">
                <input type="hidden" name="period" id="reportPeriod" value="">
            </form>
        </div>


        <button onclick="openModal()">+ Add Payroll</button>
        <hr>

        <!-- PAYROLL TABLE -->
        <table border="1" cellpadding="10">
            <tr>
                <th>Employee ID</th>
                <th>Employee</th>
                <th>Period</th>
                <th>Days Work</th>
                <th>Gross</th>
                <th>Net</th>
                <th>Action</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM payroll ORDER BY employee_id ASC"); // ASC for orderly IDs
            while ($row = $result->fetch_assoc()) {
                $dataPeriod = $row['period_from'] . '|' . $row['period_to'];
            ?>
                <tr class="payrollRow" data-period="<?= $dataPeriod ?>">
                    <td><?= $row['employee_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= date("d-M-Y", strtotime($row['period_from'])) ?> to <?= date("d-M-Y", strtotime($row['period_to'])) ?></td>
                    <td><?= $row['days_work'] ?></td>
                    <td><?= number_format($row['gross_pay'], 2) ?></td>
                    <td><?= number_format($row['net_pay'], 2) ?></td>
                    <td>
                        <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this payroll?')">Delete</a> |
                        <a href="payslip.php?id=<?= $row['id'] ?>" target="_blank">Payslip</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <!-- MODAL FOR ADD/EDIT PAYROLL -->
        <div class="modal" id="payrollModal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <form method="POST" id="payrollForm">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
                    <?php $employees = getEmployees($conn); ?>
                    <div class="floating-label">
                        <select name="employee_id" required onchange="fillEmployee(this)">
                            <option value="">Select Employee</option>
                            <?php while ($emp = $employees->fetch_assoc()) { ?>
                                <option value="<?= $emp['employee_id'] ?>" data-name="<?= $emp['name'] ?>" data-designation="<?= $emp['designation'] ?>" <?= (isset($editData) && $editData['employee_id'] == $emp['employee_id']) ? 'selected' : '' ?>><?= $emp['name'] ?></option>
                            <?php } ?>
                        </select>
                        <label>Employee</label>
                    </div>
                    <div class="floating-label"><input type="text" name="name" id="name" value="<?= $editData['name'] ?? '' ?>" readonly placeholder=" "><label>Name</label></div>
                    <div class="floating-label"><input type="text" name="designation" id="designation" value="<?= $editData['designation'] ?? '' ?>" readonly placeholder=" "><label>Designation</label></div>
                    <div class="floating-label"><input type="date" name="period_from" value="<?= $editData['period_from'] ?? '' ?>" required><label>Period From</label></div>
                    <div class="floating-label"><input type="date" name="period_to" value="<?= $editData['period_to'] ?? '' ?>" required><label>Period To</label></div>

                    <div class="floating-label">
                        <input type="number" name="days_work" value="<?= $editData['days_work'] ?? '' ?>" placeholder=" ">
                        <label>Days Worked</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="days_absent" value="<?= $editData['days_absent'] ?? '' ?>" placeholder=" ">
                        <label>Days Absent</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="basic_rate" value="<?= $editData['basic_rate'] ?? '' ?>" placeholder=" ">
                        <label>Basic Rate</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="allowance_rate" value="<?= $editData['allowance_rate'] ?? '' ?>" placeholder=" ">
                        <label>Allowance Rate</label>
                    </div>

                    <div class="floating-label">
                        <input type="number" name="regular_holiday" value="<?= $editData['regular_holiday'] ?? '' ?>" placeholder=" ">
                        <label>Regular Holiday</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="special_holiday" value="<?= $editData['special_holiday'] ?? '' ?>" placeholder=" ">
                        <label>Special Holiday</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="overtime" value="<?= $editData['overtime'] ?? '' ?>" placeholder=" ">
                        <label>Overtime</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="incentives" value="<?= $editData['incentives'] ?? '' ?>" placeholder=" ">
                        <label>Incentives</label>
                    </div>

                    <div class="floating-label">
                        <input type="number" name="addons" value="<?= $editData['addons'] ?? '' ?>" placeholder=" ">
                        <label>Add-ons</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="boarding" value="<?= $editData['boarding_allowance'] ?? '' ?>" placeholder=" ">
                        <label>Boarding Allowance</label>
                    </div>

                    <div class="floating-label">
                        <input type="number" name="sss" value="<?= $editData['sss'] ?? '' ?>" placeholder=" ">
                        <label>SSS</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="philhealth" value="<?= $editData['philhealth'] ?? '' ?>" placeholder=" ">
                        <label>PhilHealth</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="pagibig" value="<?= $editData['pagibig'] ?? '' ?>" placeholder=" ">
                        <label>Pag-IBIG</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="cash_advance" value="<?= $editData['cash_advance'] ?? '' ?>" placeholder=" ">
                        <label>Cash Advance</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="loan_sss" value="<?= $editData['loan_sss'] ?? '' ?>" placeholder=" ">
                        <label>Loan SSS</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="loan_pagibig" value="<?= $editData['loan_pagibig'] ?? '' ?>" placeholder=" ">
                        <label>Loan Pag-IBIG</label>
                    </div>
                    <div class="floating-label">
                        <input type="number" name="mp2" value="<?= $editData['mp2'] ?? '' ?>" placeholder=" ">
                        <label>MP2</label>
                    </div>
                    <div style="text-align:center; margin-top:20px;">
                        <?php if ($editData): ?>
                            <button type="submit" name="update">Update Payroll</button>
                        <?php else: ?>
                            <button type="submit" name="save">Compute & Save</button>
                        <?php endif; ?>
                        <button type="button" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function fillEmployee(select) {
                let option = select.options[select.selectedIndex];
                document.getElementById('name').value = option.getAttribute('data-name');
                document.getElementById('designation').value = option.getAttribute('data-designation');
            }

            function openModal() {
                document.getElementById('payrollModal').style.display = 'flex';
            }

            function closeModal() {
                document.getElementById('payrollModal').style.display = 'none';
            }
            <?php if (isset($editData)) { ?> openModal();
            <?php } ?>
        </script>
    </div>
    <!-- ERROR MODAL -->
    <div class="modal" id="errorModal">
        <div class="modal-content" style="background:#8b0000; color:#fff; text-align:center;">
            <span class="close" onclick="closeErrorModal()">&times;</span>
            <p id="errorMessage" style="font-size:16px; margin:20px 0;"></p>
            <button type="button" onclick="closeErrorModal()">OK</button>
        </div>
    </div>
    <script>
        // Modal for Add/Edit Payroll
        function fillEmployee(select) {
            let option = select.options[select.selectedIndex];
            document.getElementById('name').value = option.getAttribute('data-name');
            document.getElementById('designation').value = option.getAttribute('data-designation');
        }

        function openModal() {
            document.getElementById('payrollModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('payrollModal').style.display = 'none';
        }

        <?php if (isset($editData)) { ?> openModal();
        <?php } ?>

        // --- Payroll Table Filter & Report Handling ---
        const reportPeriodInput = document.getElementById('reportPeriod'); // hidden input for report.php
        const periodFilter = document.getElementById('periodFilter'); // dropdown select
        const reportForm = document.getElementById('reportForm'); // form to generate report 
        const payrollRows = document.querySelectorAll('.payrollRow'); // all payroll table rows

        // Function to filter table by selected period
        function filterTable() {
            const selectedPeriod = periodFilter.value;
            reportPeriodInput.value = selectedPeriod === 'all' ? '' : selectedPeriod;

            payrollRows.forEach(row => {
                if (selectedPeriod === 'all' || row.dataset.period === selectedPeriod) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Listen for dropdown change
        periodFilter.addEventListener('change', filterTable);

        // Initial filter on page load
        filterTable();

        // Show the error modal with a custom message
        function showError(message) {
            document.getElementById('errorMessage').innerText = message;
            document.getElementById('errorModal').style.display = 'flex';
        }

        // Close the error modal
        function closeErrorModal() {
            document.getElementById('errorModal').style.display = 'none';
        }

        // Validate period selection before generating report
        reportForm.addEventListener('submit', function(e) {
            const selectedPeriod = periodFilter.value;
            if (selectedPeriod === 'all' || selectedPeriod === '') {
                e.preventDefault(); // stop form submission
                showError('Please select a payroll period first!');
            } else {
                reportPeriodInput.value = selectedPeriod; // update hidden input
            }
        });
    </script>

</body>

</html>