<?php
ob_start();
require_once('../tcpdf/tcpdf.php');
require_once('../config/db.php');

// ===== GET PERIOD =====
if (isset($_GET['period'])) {
    list($start, $end) = explode('|', $_GET['period']);
} else {
    $start = $_GET['start'] ?? '';
    $end   = $_GET['end'] ?? '';
}

if (empty($start) || empty($end)) {
    die("Payroll start and end dates are required.");
}

// ===== FETCH DATA =====
$sql = "SELECT * FROM payroll 
        WHERE period_from >= '$start' AND period_to <= '$end'
        ORDER BY employee_id ASC";
$result = $conn->query($sql);

// ===== TCPDF SETUP =====
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetMargins(5, 10, 5);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->SetFont('helvetica', '', 7);
$pdf->AddPage();

// ===== COMPANY HEADER =====
if (file_exists('../MOCEADPlogo.jpeg')) {
    $pdf->Image('../MOCEADPlogo.jpeg', 5, 8, 25);
}

$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 6, "P&S | MOCEADP", 0, 1, 'C');

$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 6, "PAYROLL REPORT", 0, 1, 'C');

$pdf->SetFont('helvetica', 'I', 9);
$pdf->Cell(0, 6, "Period: ".date("d-M-Y", strtotime($start))." to ".date("d-M-Y", strtotime($end)), 0, 1, 'C');

$pdf->Ln(3);

// ================= PAGE 1 =================
$header1 = [
    'ID','Employee','Designation','Days Work','Days Absent',
    'Basic','Salary','Allow','Allow Total','Reg Hol','Spec Hol',
    'OT','Incentives','Add-ons','Boarding'
];

$w1 = [
    10, 40, 35, 12, 12, 15, 20, 15, 20,
    15, 15, 15, 20, 15, 18
];

// HEADER
$pdf->SetFont('helvetica','B',7);
$pdf->SetFillColor(220,220,220);
for($i=0;$i<count($header1);$i++){
    $pdf->Cell($w1[$i],6,$header1[$i],1,0,'C',1);
}
$pdf->Ln();

// TOTALS INIT
$totals = array_fill(0, 28, 0);

// CONTENT
$pdf->SetFont('helvetica','',7);
$count = 1;

mysqli_data_seek($result, 0);

while($row = $result->fetch_assoc()){

    // accumulate totals
    $totals[3] += $row['days_work'];
    $totals[4] += $row['days_absent'];
    $totals[5] += $row['basic_rate'];
    $totals[6] += $row['total_salary'];
    $totals[7] += $row['allowance_rate'];
    $totals[8] += $row['total_allowance'];
    $totals[9] += $row['regular_holiday'];
    $totals[10] += $row['special_holiday'];
    $totals[11] += $row['overtime'];
    $totals[12] += $row['incentives'];
    $totals[13] += $row['addons'];
    $totals[14] += $row['boarding_allowance'];
    $totals[15] += $row['gross_pay'];
    $totals[16] += $row['absence_deduction'];
    $totals[17] += $row['sss'];
    $totals[18] += $row['philhealth'];
    $totals[19] += $row['pagibig'];
    $totals[20] += $row['cash_advance'];
    $totals[21] += $row['loan_sss'];
    $totals[22] += $row['loan_pagibig'];
    $totals[23] += $row['mp2'];
    $totals[24] += $row['total_deductions'];
    $totals[25] += $row['net_pay'];
    $totals[26] += $row['bank_amount'];

    $pdf->Cell($w1[0],5,$count,1);
    $pdf->Cell($w1[1],5,$row['name'],1);
    $pdf->Cell($w1[2],5,$row['designation'],1);
    $pdf->Cell($w1[3],5,$row['days_work'],1,0,'R');
    $pdf->Cell($w1[4],5,$row['days_absent'],1,0,'R');
    $pdf->Cell($w1[5],5,number_format($row['basic_rate'],2),1,0,'R');
    $pdf->Cell($w1[6],5,number_format($row['total_salary'],2),1,0,'R');
    $pdf->Cell($w1[7],5,number_format($row['allowance_rate'],2),1,0,'R');
    $pdf->Cell($w1[8],5,number_format($row['total_allowance'],2),1,0,'R');
    $pdf->Cell($w1[9],5,number_format($row['regular_holiday'],2),1,0,'R');
    $pdf->Cell($w1[10],5,number_format($row['special_holiday'],2),1,0,'R');
    $pdf->Cell($w1[11],5,number_format($row['overtime'],2),1,0,'R');
    $pdf->Cell($w1[12],5,number_format($row['incentives'],2),1,0,'R');
    $pdf->Cell($w1[13],5,number_format($row['addons'],2),1,0,'R');
    $pdf->Cell($w1[14],5,number_format($row['boarding_allowance'],2),1,0,'R');
    $pdf->Ln();
    $count++;
}

// ===== TOTAL ROW PAGE 1 =====
$pdf->SetFont('helvetica','B',7);
$pdf->SetFillColor(255,255,153);

$pdf->Cell($w1[0]+$w1[1]+$w1[2],6,"TOTAL",1,0,'C',1);
$pdf->Cell($w1[3],6,'',1,0,'C',1); // skip Days Work
$pdf->Cell($w1[4],6,'',1,0,'C',1); // skip Days Absent
$pdf->Cell($w1[5],6,'',1,0,'C',1); // skip Basic

$pdf->Cell($w1[6],6,number_format($totals[6],2),1,0,'R',1);
$pdf->Cell($w1[7],6,number_format($totals[7],2),1,0,'R',1);
$pdf->Cell($w1[8],6,number_format($totals[8],2),1,0,'R',1);
$pdf->Cell($w1[9],6,number_format($totals[9],2),1,0,'R',1);
$pdf->Cell($w1[10],6,number_format($totals[10],2),1,0,'R',1);
$pdf->Cell($w1[11],6,number_format($totals[11],2),1,0,'R',1);
$pdf->Cell($w1[12],6,number_format($totals[12],2),1,0,'R',1);
$pdf->Cell($w1[13],6,number_format($totals[13],2),1,0,'R',1);
$pdf->Cell($w1[14],6,number_format($totals[14],2),1,0,'R',1);

// ================= PAGE 2 =================
$pdf->AddPage();

// ===== HEADER WITH EMPLOYEE NAME =====
$header2 = [
    'Employee',
    'Gross','Abs Ded','SSS','PhilH','PagIBIG','Cash Adv',
    'Loan SSS','Loan PagIBIG','MP2','Total Ded','Net Pay','Bank','Remarks'
];

// ADJUSTED WIDTHS (FULL A4 FIT)
$w2 = [
    40,
    20,18,12,12,12,15,
    15,15,12,18,18,18,30
];

// HEADER
$pdf->SetFont('helvetica','B',7);
$pdf->SetFillColor(220,220,220);
for($i=0;$i<count($header2);$i++){
    $pdf->Cell($w2[$i],6,$header2[$i],1,0,'C',1);
}
$pdf->Ln();

// RESET QUERY
$result = $conn->query($sql);

// CONTENT
$pdf->SetFont('helvetica','',7);

while($row = $result->fetch_assoc()){
    $pdf->Cell($w2[0],5,$row['name'],1); // ✅ NAME ADDED

    $pdf->Cell($w2[1],5,number_format($row['gross_pay'],2),1,0,'R');
    $pdf->Cell($w2[2],5,number_format($row['absence_deduction'],2),1,0,'R');
    $pdf->Cell($w2[3],5,number_format($row['sss'],2),1,0,'R');
    $pdf->Cell($w2[4],5,number_format($row['philhealth'],2),1,0,'R');
    $pdf->Cell($w2[5],5,number_format($row['pagibig'],2),1,0,'R');
    $pdf->Cell($w2[6],5,number_format($row['cash_advance'],2),1,0,'R');
    $pdf->Cell($w2[7],5,number_format($row['loan_sss'],2),1,0,'R');
    $pdf->Cell($w2[8],5,number_format($row['loan_pagibig'],2),1,0,'R');
    $pdf->Cell($w2[9],5,number_format($row['mp2'],2),1,0,'R');
    $pdf->Cell($w2[10],5,number_format($row['total_deductions'],2),1,0,'R');
    $pdf->Cell($w2[11],5,number_format($row['net_pay'],2),1,0,'R');
    $pdf->Cell($w2[12],5,number_format($row['bank_amount'],2),1,0,'R');
    $pdf->Cell($w2[13],5,'',1); // Remarks
    $pdf->Ln();
}

// ===== TOTAL ROW =====
$pdf->SetFont('helvetica','B',7);
$pdf->SetFillColor(255,255,153);

$pdf->Cell($w2[0],6,"TOTAL",1,0,'C',1);
$pdf->Cell($w2[1],6,number_format($totals[15],2),1,0,'R',1);
$pdf->Cell($w2[2],6,number_format($totals[16],2),1,0,'R',1);
$pdf->Cell($w2[3],6,number_format($totals[17],2),1,0,'R',1);
$pdf->Cell($w2[4],6,number_format($totals[18],2),1,0,'R',1);
$pdf->Cell($w2[5],6,number_format($totals[19],2),1,0,'R',1);
$pdf->Cell($w2[6],6,number_format($totals[20],2),1,0,'R',1);
$pdf->Cell($w2[7],6,number_format($totals[21],2),1,0,'R',1);
$pdf->Cell($w2[8],6,number_format($totals[22],2),1,0,'R',1);
$pdf->Cell($w2[9],6,number_format($totals[23],2),1,0,'R',1);
$pdf->Cell($w2[10],6,number_format($totals[24],2),1,0,'R',1);
$pdf->Cell($w2[11],6,number_format($totals[25],2),1,0,'R',1);
$pdf->Cell($w2[12],6,number_format($totals[26],2),1,0,'R',1);
$pdf->Cell($w2[13],6,'',1);

// ===== SIGNATURE SECTION =====
$pdf->Ln(10);

$pdf->SetFont('helvetica','',9);

$pdf->Cell(120,6,"Prepared by:",0,0,'L');
$pdf->Cell(120,6,"Approved by:",0,1,'L');

$pdf->Ln(10);

$pdf->Cell(120,6,"_________________________",0,0,'L');
$pdf->Cell(120,6,"_________________________",0,1,'L');

$pdf->Cell(120,6,"Admin / Finance",0,0,'L');
$pdf->Cell(120,6,"GM - Finance Manager",0,1,'L');

// OUTPUT
$pdf->Output('PayrollReport.pdf','I');
ob_end_flush();
?>