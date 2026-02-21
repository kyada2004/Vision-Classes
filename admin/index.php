<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get table record count
function getCount($conn, $table) {
    $sql = "SELECT COUNT(*) AS count FROM $table";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['count'];
}

// Get counts for the dashboard
$userCount = getCount($conn, "users");
$adminCount = getCount($conn, "admin");
$placementCount = getCount($conn, "placement");
$registrationCount = getCount($conn, "registrations");
$contactCount = getCount($conn, "contacts");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- External Styles -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        .overview-boxes {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px;
        }

        .overview-boxes a {
            text-decoration: none;
            flex: 1 1 calc(20% - 20px);
            min-width: 220px;
        }

        .box {
            padding: 20px;
            border-radius: 12px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .box:hover {
            transform: scale(1.05);
            cursor: pointer;
        }

        .icon {
            font-size: 2rem;
        }

        .blue { background-color: #2196f3; }
        .green { background-color: #4caf50; }
        .gray { background-color: #607d8b; }
        .orange { background-color: #ff9800; }
        .purple { background-color: #9c27b0; }

        .chart-container {
            margin: 40px 30px;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            flex: 1;
        }

        .chart-row {
            display: flex;
            gap: 20px;
            margin: 30px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image">
                <img src="images/vision.png" alt="Logo">
            </div>
            <span class="logo_name">Vision Classes</span>
        </div>

        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="index.php"><i class="uil uil-estate"></i><span class="link-name">Dashboard</span></a></li>
                <li><a href="admin.php"><i class="uil uil-thumbs-up"></i><span class="link-name">Admin</span></a></li>
                <li><a href="user.php"><i class="uil uil-comments"></i><span class="link-name">User</span></a></li>
                <li><a href="placement.php"><i class="uil uil-user"></i><span class="link-name">Placement</span></a></li>
                <li><a href="registrations.php"><i class="uil uil-chart"></i><span class="link-name">Registrations</span></a></li>
                <li><a href="contact.php"><i class="uil uil-files-landscapes"></i><span class="link-name">Contacts</span></a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="overview-boxes">
            <a href="user.php">
                <div class="box blue">
                    <div>
                        <span>Users</span>
                        <h3><?= $userCount ?></h3>
                    </div>
                    <div class="icon"><i class="uil uil-users-alt"></i></div>
                </div>
            </a>
            <a href="admin.php">
                <div class="box green">
                    <div>
                        <span>Admins</span>
                        <h3><?= $adminCount ?></h3>
                    </div>
                    <div class="icon"><i class="uil uil-user-shield"></i></div>
                </div>
            </a>
            <a href="placement.php">
                <div class="box gray">
                    <div>
                        <span>Placement</span>
                        <h3><?= $placementCount ?></h3>
                    </div>
                    <div class="icon"><i class="uil uil-briefcase"></i></div>
                </div>
            </a>
            <a href="registrations.php">
                <div class="box orange">
                    <div>
                        <span>Registrations</span>
                        <h3><?= $registrationCount ?></h3>
                    </div>
                    <div class="icon"><i class="uil uil-user-plus"></i></div>
                </div>
            </a>
            <a href="contact.php">
                <div class="box purple">
                    <div>
                        <span>Contacts</span>
                        <h3><?= $contactCount ?></h3>
                    </div>
                    <div class="icon"><i class="uil uil-envelope"></i></div>
                </div>
            </a>
        </div>

        <div class="chart-row">
            <div class="chart-container">
                <canvas id="barChart"></canvas>
            </div>
            <div class="chart-container">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </section>

    <script>
        const userCount = <?= $userCount ?? 0 ?>;
        const adminCount = <?= $adminCount ?? 0 ?>;
        const placementCount = <?= $placementCount ?? 0 ?>;
        const registrationCount = <?= $registrationCount ?? 0 ?>;
        const contactCount = <?= $contactCount ?? 0 ?>;

        const labels = ['Users', 'Admins', 'Placement', 'Registrations', 'Contacts'];
        const dataValues = [userCount, adminCount, placementCount, registrationCount, contactCount];
        const colors = ['#2196f3', '#4caf50', '#607d8b', '#ff9800', '#9c27b0'];

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Records',
                    data: dataValues,
                    backgroundColor: colors,
                    borderColor: colors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    </script>
</body>
</html>


