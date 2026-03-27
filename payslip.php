<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('Payroll ID not provided.'); window.location='payroll.php';</script>";
    exit();
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM payroll WHERE id=$id");
if ($result->num_rows == 0) {
    echo "<script>alert('Payroll record not found.'); window.location='payroll.php';</script>";
    exit();
}

$payroll = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payslip - <?= $payroll['name'] ?></title>
    <style>
        /* GENERAL STYLES */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .payslip-container {
            width: 100%;
            max-width: 700px;
            margin: auto;
            border: 1px solid #000;
            padding: 15px;
            box-sizing: border-box;
        }
        .header {
            text-align: center;
        }
        .header img {
            max-height: 80px;
        }
        .header h2, .header h3 {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table td, table th {
            border: 1px solid #000;
            padding: 4px;
            text-align: left; /* align all values to left */
        }
        table th {
            background-color: #f0f0f0;
        }
        .totals td {
            font-weight: bold;
        }
        .totals td.label {
            width: 70%;
        }
        .signatures td {
            border: none;
            padding: 20px 10px 0 10px;
            text-align: center;
        }

        /* PRINT OPTIMIZATION */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .print-btn {
                display: none;
            }
            .payslip-container {
                border: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }
        }

        /* PRINT BUTTON */
        .print-btn {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- PRINT BUTTON -->
<button class="print-btn" onclick="window.print()">🖨 Print Payslip</button>

<div class="payslip-container">
    <!-- Header with logo -->
    <div class="header">
        <img src="MOCEADPlogo.jpeg" alt="Company Logo">
        <h2>P&S|MOCEADP</h2>
        <h3>Payslip</h3>
        <p>Payroll Period: <?= date("d-M-Y", strtotime($payroll['period_from'])) ?> 
            to <?= date("d-M-Y", strtotime($payroll['period_to'])) ?></p>
    </div>

    <!-- Employee Details -->
    <table>
        <tr>
            <td><strong>Employee ID:</strong> <?= $payroll['employee_id'] ?></td>
            <td><strong>Name:</strong> <?= $payroll['name'] ?></td>
        </tr>
        <tr>
            <td><strong>Designation:</strong> <?= $payroll['designation'] ?></td>
            <td><strong>Status:</strong> Active</td>
        </tr>
    </table>

    <!-- Earnings -->
    <table>
        <tr>
            <th>Earnings</th>
            <th>Amount</th>
        </tr>
        <tr><td>Basic Salary</td><td><?= number_format($payroll['total_salary'], 2) ?></td></tr>
        <tr><td>Allowance</td><td><?= number_format($payroll['total_allowance'], 2) ?></td></tr>
        <tr><td>Regular Holiday</td><td><?= number_format($payroll['regular_holiday'], 2) ?></td></tr>
        <tr><td>Special Holiday</td><td><?= number_format($payroll['special_holiday'], 2) ?></td></tr>
        <tr><td>Overtime / Adjustment</td><td><?= number_format($payroll['overtime'], 2) ?></td></tr>
        <tr><td>Incentives / Bonus</td><td><?= number_format($payroll['incentives'], 2) ?></td></tr>
        <tr><td>Add-ons / Transport Allowance</td><td><?= number_format($payroll['addons'], 2) ?></td></tr>
        <tr><td>Boarding Allowance</td><td><?= number_format($payroll['boarding_allowance'], 2) ?></td></tr>
    </table>

    <!-- Deductions -->
    <table>
        <tr>
            <th>Deductions</th>
            <th>Amount</th>
        </tr>
        <tr><td>Absence / Unpaid Leave</td><td><?= number_format($payroll['absence_deduction'], 2) ?></td></tr>
        <tr><td>SSS</td><td><?= number_format($payroll['sss'], 2) ?></td></tr>
        <tr><td>PhilHealth</td><td><?= number_format($payroll['philhealth'], 2) ?></td></tr>
        <tr><td>Pag-IBIG</td><td><?= number_format($payroll['pagibig'], 2) ?></td></tr>
        <tr><td>Cash Advance</td><td><?= number_format($payroll['cash_advance'], 2) ?></td></tr>
        <tr><td>Loan SSS</td><td><?= number_format($payroll['loan_sss'], 2) ?></td></tr>
        <tr><td>Loan Pag-IBIG</td><td><?= number_format($payroll['loan_pagibig'], 2) ?></td></tr>
        <tr><td>MP2 Savings</td><td><?= number_format($payroll['mp2'], 2) ?></td></tr>
    </table>

    <!-- Totals -->
    <table class="totals">
        <tr><td class="label">Gross Pay:</td><td><?= number_format($payroll['gross_pay'], 2) ?></td></tr>
        <tr><td class="label">Total Deductions:</td><td><?= number_format($payroll['total_deductions'], 2) ?></td></tr>
        <tr><td class="label">Net Pay:</td><td><?= number_format($payroll['net_pay'], 2) ?></td></tr>
        <tr><td class="label">Transacted Through Bank:</td><td><?= number_format($payroll['bank_amount'], 2) ?></td></tr>
    </table>

    <!-- Signature Lines -->
    <table class="signatures">
        <tr>
            <td>Prepared By:<br><br>__________________________<br>DIC Admin/Accounts & Finance</td>
            <td>Received By:<br><br>__________________________<br>Employee Signature</td>
        </tr>
    </table>
</div>

</body>
</html>