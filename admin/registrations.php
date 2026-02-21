<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

function getTableData($conn, $table, $limit = 20) {
    $limit = intval($limit); // sanitize input
    $sql = "SELECT * FROM $table ORDER BY created_at DESC LIMIT $limit";
    $result = $conn->query($sql);
    $rows = [];

    while($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

$limit = isset($_GET['limit']) ? $_GET['limit'] : 20;
$registrations = getTableData($conn, "registrations", $limit);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrations - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <style>
        .activity-table {
            width: 100%;
            border: 1px solid #ccc;
            font-size: 14px;
            text-align: left;
            border-collapse: collapse;
        }
        .activity-table th,
        .activity-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .activity-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            white-space: nowrap;
        }
        .activity-data-wrapper {
            overflow-x: auto;
            margin-top: 20px;
        }
        .activity-table td a {
            color: #007bff;
            text-decoration: none;
        }
        .activity-table td a:hover {
            text-decoration: underline;
        }
        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 10px;
            gap: 10px;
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
                <li><a href="admin.php"><i class="uil uil-chart"></i><span class="link-name">Admin</span></a></li>
                <li><a href="user.php"><i class="uil uil-chart"></i><span class="link-name">User</span></a></li>
                <li><a href="placement.php"><i class="uil uil-comments"></i><span class="link-name">Placement</span></a></li>
                <li><a href="registrations.php" class="active"><i class="uil uil-database"></i><span class="link-name">Registrations</span></a></li>
                <li><a href="contact.php"><i class="uil uil-share"></i><span class="link-name">Contact us</span></a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
        </div>

        <div class="dash-content">
            <div class="activity">
                <div class="title">
                    <i class="uil uil-list-ul"></i>
                    <span class="text">Registration Records</span>
                </div>

                <!-- Show entries & search -->
                <div class="table-controls">
                    <form method="get" id="entryForm">
                        Show 
                        <select name="limit" onchange="document.getElementById('entryForm').submit();">
                            <option value="5" <?= $limit == 5 ? 'selected' : '' ?>>5</option>
                            <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                            <option value="20" <?= $limit == 20 ? 'selected' : '' ?>>20</option>
                            <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                        </select> 
                        entries
                    </form>

                    <div class="search-box">
                        <i class="uil uil-search"></i>
                        <input type="text" id="searchInput" placeholder="Search here...">
                    </div>
                </div>

                <!-- Table -->
                <div class="activity-data-wrapper">
                    <table class="activity-table" id="registrationTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Address</th>
                                <th>Degree</th>
                                <th>Field</th>
                                <th>CV Path</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['first_name']) ?></td>
                                <td><?= htmlspecialchars($row['last_name']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['service']) ?></td>
                                <td><?= htmlspecialchars($row['address']) ?></td>
                                <td><?= htmlspecialchars($row['degree']) ?></td>
                                <td><?= htmlspecialchars($row['field']) ?></td>
                                <td><a href="<?= htmlspecialchars($row['cv_path']) ?>" download="<?= basename($row['cv_path']) ?>">Download</a></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Search script -->
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            var filter = this.value.toLowerCase();
            var rows = document.querySelectorAll("#registrationTable tbody tr");

            rows.forEach(function(row) {
                let match = false;
                row.querySelectorAll("td").forEach(function(cell) {
                    if (cell.textContent.toLowerCase().includes(filter)) {
                        match = true;
                    }
                });
                row.style.display = match ? "" : "none";
            });
        });
    </script>
</body>
</html>
