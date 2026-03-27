<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MOCEADP Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .main {
            transition: margin-left 0.35s ease;
        }

        body {
            display: flex;
            height: 100vh;
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            background: #0a1f44;
            color: #fff;
            padding: 20px;
            overflow: hidden;

            /* 🔥 smooth animation */
            transition: width 0.35s ease, padding 0.35s ease;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1e3c72;
            color: #fff;
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: #85c5eb;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .topbar .user {
            font-weight: 500;
        }

        /* CONTENT */
        .content {
            padding: 20px;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            background: #1e3c72;
            color: #fff;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        /* LOGOUT BUTTON */
        .logout {
            text-decoration: none;
            background: #e74c3c;
            color: #fff;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .logout:hover {
            background: #c0392b;
        }

        .sidebar a.active {
            background: #1e3c72;
            color: #fff;
        }

        /* ICON FIX */
        .sidebar a i {
            min-width: 25px;
            text-align: center;
            font-size: 16px;
        }

        /* SMOOTH PAGE TRANSITION */
        #contentFrame {
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.35s ease, transform 0.35s ease;
            display: none;
        }

        /* ACTIVE STATE (VISIBLE PAGE) */
        #contentFrame.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Toggle button */
        #toggleBtn {
            background: #0a1f44;
            color: #fff;
            border: none;
            padding: 6px 10px;
            margin-right: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Smooth sidebar transition */
        .sidebar {
            transition: width 0.3s ease;
            overflow: hidden;
        }

        /* COLLAPSED STATE */
        .sidebar.collapsed {
            width: 70px;
            padding: 20px 10px;
        }

        /* Hide text when collapsed */
        .sidebar.collapsed span {
            display: none;
        }

        /* COLLAPSED TEXT HIDE (smooth) */
        .sidebar.collapsed a span {
            opacity: 0;
            transform: translateX(-10px);
            pointer-events: none;
        }

        /* TEXT ANIMATION */
        .sidebar a span {
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        /* Center icons when collapsed */
        .sidebar.collapsed a {
            text-align: center;
        }

        /* Hide logo text */
        .sidebar.collapsed #logoText {
            display: none;
        }

        /* LOGO ANIMATION */
        #logoText {
            transition: opacity 0.2s ease;
        }

        .sidebar.collapsed #logoText {
            opacity: 0;
        }

        /* TOOLTIP STYLE */
        .sidebar a {
            position: relative;

            display: flex;
            align-items: center;
            color: #ccc;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 10px;

            transition: all 0.25s ease;
            white-space: nowrap;


        }

        /* Tooltip hidden by default */
        .sidebar.collapsed a::after {
            content: attr(data-title);
            position: absolute;
            left: 80px;
            top: 50%;
            transform: translateY(-50%);
            background: #000;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: 0.2s;
            font-size: 12px;
        }

        /* HOVER EFFECT */
        .sidebar a:hover {
            background: #1e3c72;
            color: #fff;
            transform: translateX(3px);
        }


        /* Show tooltip on hover */
        .sidebar.collapsed a:hover::after {
            opacity: 1;
        }

        #dashboardHome {
            transition: opacity 0.3s ease;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <h2 id="logoText">MOCEADP</h2>

        <a href="#" onclick="showDashboard(this)" class="active" data-title="Dashboard">
            <i class="fas fa-home"></i> <span>Dashboard</span>
        </a>

        <a href="#" onclick="loadPage('employees.php', this)" data-title="Manage Employees">
            <i class="fas fa-users"></i> <span>Manage Employees</span>
        </a>

        <a href="#" onclick="loadPage('payroll.php', this)" data-title="Manage Payroll">
            <i class="fas fa-money-bill-wave"></i> <span>Manage Payroll</span>
        </a>

        <a href="#" onclick="loadPage('generate_report.php', this)" data-title="Reports">
            <i class="fas fa-file-alt"></i> <span>Reports</span>
        </a>
    </div>
    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <button onclick="toggleSidebar()" id="toggleBtn">☰</button>
                Dashboard
            </div>
            <div>
                <span class="user">Welcome, <?php echo $_SESSION['user']; ?></span>
                <a href="../auth/logout.php" class="logout">Logout</a>
            </div>

        </div>

        <!-- CONTENT -->
        <!-- CONTENT -->
        <div class="content">

            <!-- DEFAULT DASHBOARD VIEW -->
            <div id="dashboardHome">
                <h2 style="margin-bottom: 20px;">Payroll System Overview</h2>

                <div class="cards">

                    <div class="card" onclick="loadPage('employees.php')">
                        <h3>Employees</h3>
                        <p>Manage employee records</p>
                    </div>

                    <div class="card" onclick="loadPage('payroll.php')">
                        <h3>Payroll</h3>
                        <p>Process salaries and deductions</p>
                    </div>

                    <div class="card" onclick="loadPage('generate_report.php')">
                        <h3>Reports</h3>
                        <p>Generate payroll reports</p>
                    </div>

                </div>
            </div>

            <!-- DYNAMIC CONTENT (THIS LOADS OTHER PAGES) -->
            <iframe id="contentFrame" style="width:100%; height:80vh; border:none; display:none;"></iframe>

        </div>

        <script>
            const sidebar = document.getElementById('sidebar');

            // LOAD SAVED SIDEBAR STATE
            window.onload = function() {
                const savedState = localStorage.getItem('sidebar');

                if (savedState === 'collapsed') {
                    sidebar.classList.add('collapsed');
                }
            };

            function setActive(clickedLink) {
                let links = document.querySelectorAll('.sidebar a');
                links.forEach(link => link.classList.remove('active'));
                clickedLink.classList.add('active');
            }

            function loadPage(page, el) {
                setActive(el);

                const home = document.getElementById('dashboardHome');
                const frame = document.getElementById('contentFrame');

                // Fade OUT current content first
                home.style.opacity = 0;

                frame.classList.remove('show');
                frame.style.display = 'block';

                setTimeout(() => {
                    home.style.display = 'none';

                    frame.src = page;
                }, 200);

                // When page loads → fade IN
                frame.onload = function() {
                    setTimeout(() => {
                        frame.classList.add('show');
                    }, 50);
                };
            }

            function showDashboard(el) {
                setActive(el);

                const home = document.getElementById('dashboardHome');
                const frame = document.getElementById('contentFrame');

                frame.classList.remove('show');

                setTimeout(() => {
                    frame.style.display = 'none';
                    frame.src = "";

                    home.style.display = 'block';

                    setTimeout(() => {
                        home.style.opacity = 1;
                    }, 50);
                }, 200);
            }
            // 🔥 UPGRADED SIDEBAR TOGGLE (WITH SAVE STATE)
            function toggleSidebar() {
                sidebar.classList.toggle('collapsed');

                if (sidebar.classList.contains('collapsed')) {
                    localStorage.setItem('sidebar', 'collapsed');
                } else {
                    localStorage.setItem('sidebar', 'expanded');
                }
            }
        </script>
</body>

</html>