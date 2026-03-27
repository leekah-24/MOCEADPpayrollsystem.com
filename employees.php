<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

// ADD EMPLOYEE
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $status = $_POST['status'];

    // --- Reuse numeric IDs ---
    $result = $conn->query("SELECT id FROM employees ORDER BY id ASC");
    $usedIDs = [];
    while ($row = $result->fetch_assoc()) {
        $usedIDs[] = (int)$row['id'];
    }

    $nextID = 1;
    while (in_array($nextID, $usedIDs)) {
        $nextID++;
    }

    // --- Reuse Employee numbers ---
    $result = $conn->query("SELECT employee_id FROM employees ORDER BY employee_id ASC");
    $usedEmpNums = [];
    while ($row = $result->fetch_assoc()) {
        $num = (int) str_replace('EMP', '', $row['employee_id']);
        $usedEmpNums[] = $num;
    }

    $nextEmpNum = 1;
    while (in_array($nextEmpNum, $usedEmpNums)) {
        $nextEmpNum++;
    }

    $employee_id = "EMP" . str_pad($nextEmpNum, 3, "0", STR_PAD_LEFT);

    // Insert employee
    $conn->query("INSERT INTO employees (id, employee_id, name, designation, status)
                  VALUES ('$nextID', '$employee_id', '$name', '$designation', '$status')");

    // --- REDIRECT AFTER POST ---
    header("Location: employees.php");
    exit();
}
/***if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $status = $_POST['status'];

    // GET ALL EXISTING EMPLOYEE IDS
    $result = $conn->query("SELECT employee_id FROM employees ORDER BY employee_id ASC");

    $usedNumbers = [];

    while ($row = $result->fetch_assoc()) {
        $num = (int) str_replace('EMP', '', $row['employee_id']);
        $usedNumbers[] = $num;
    }

    // FIND FIRST AVAILABLE NUMBER (REUSE DELETED IDS)
    $nextNum = 1;
    while (in_array($nextNum, $usedNumbers)) {
        $nextNum++;
    }

    $employee_id = "EMP" . str_pad($nextNum, 3, "0", STR_PAD_LEFT);

    $conn->query("INSERT INTO employees (employee_id, name, designation, status)
                  VALUES ('$employee_id', '$name', '$designation', '$status')");
}***/

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $status = $_POST['status'];

    $conn->query("UPDATE employees SET 
        name='$name',
        designation='$designation',
        status='$status'
        WHERE id=$id
    ");
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM employees WHERE id=$id");
}

// EDIT FETCH
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM employees WHERE id=$id");
    $editData = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Employees - MOCEADP</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 20px;
        }

        /* HEADER */
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-primary {
            background: #1e3c72;
            color: #fff;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 20px;
        }

        th {
            background: #1e3c72;
            color: #fff;
        }

        th,
        td {
            padding: 12px;
            text-align: center;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #081a3a;
            padding: 25px;
            border-radius: 12px;
            width: 350px;
        }

        /* FLOATING INPUT */
        .input-group {
            position: relative;
            margin-bottom: 20px;
            margin-right: 20px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cccccc;
            border-radius: 8px;
        }

        .input-group label {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            background: #fff;
            padding: 0 5px;
            color: #888;
            transition: 0.3s;
        }

        .input-group input:focus+label,
        .input-group input:valid+label {
            top: -8px;
            font-size: 12px;
            color: #1e3c72;
        }

        /* ACTION */
        .action a {
            margin: 0 5px;
            cursor: pointer;
        }

        .edit {
            color: blue;
        }

        .delete {
            color: red;
        }
    </style>

</head>

<body>

    <div class="top">
        <h2>Employee Management</h2>
        <div>
            <button class="btn btn-primary" onclick="openModal()">+ Add Employee</button>

        </div>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM employees ORDER BY employee_id ASC");
        while ($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['employee_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['designation'] ?></td>
                <td><?= $row['status'] ?></td>
                <td class="action">
                    <a class="edit" onclick="editEmployee(
        '<?= $row['id'] ?>',
        '<?= $row['name'] ?>',
        '<?= $row['designation'] ?>',
        '<?= $row['status'] ?>'
    )">Edit</a>

                    <a class="delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this employee?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <!-- MODAL -->
    <div class="modal" id="modal">
        <div class="modal-content">

            <form method="POST">

                <input type="hidden" name="id" id="emp_id">

                <div class="input-group">
                    <input type="text" name="name" id="name" required>
                    <label>Name</label>
                </div>

                <div class="input-group">
                    <input type="text" name="designation" id="designation" required>
                    <label>Designation</label>
                </div>

                <div class="input-group">
                    <select name="status" id="status" required>
                        <option value=""></option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                    <label>Status</label>
                </div>

                <button type="submit" name="add" id="submitBtn" class="btn btn-primary">Add</button>
                <button type="button" onclick="closeModal()" class="btn">Cancel</button>

            </form>

        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById("modal").style.display = "flex";

            document.getElementById("emp_id").value = "";
            document.getElementById("name").value = "";
            document.getElementById("designation").value = "";
            document.getElementById("status").value = "";

            document.getElementById("submitBtn").name = "add";
            document.getElementById("submitBtn").innerText = "Add Employee";
        }

        function closeModal() {
            document.getElementById("modal").style.display = "none";
        }

        function editEmployee(id, name, designation, status) {
            openModal();

            document.getElementById("emp_id").value = id;
            document.getElementById("name").value = name;
            document.getElementById("designation").value = designation;
            document.getElementById("status").value = status;

            document.getElementById("submitBtn").name = "update";
            document.getElementById("submitBtn").innerText = "Update Employee";
        }
    </script>

</body>

</html>