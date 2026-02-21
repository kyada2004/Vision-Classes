<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getTableData($conn, $table) {

    // Updated query to match your actual columns
    $sql = "SELECT 
                id,
                first_name,
                last_name,
                phone,
                service,
                address,
                degree AS education,
                companies,
                field AS field_name,
                cv AS cv_path,
                applied_at AS created_at
            FROM $table
            ORDER BY applied_at DESC
            LIMIT 100";
            
    $result = $conn->query($sql);
    $rows = [];

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }

    return $rows;
}

$placements = getTableData($conn, "placement");
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Placement Data - Vision Classes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <link rel="stylesheet" href="style.css">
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
                <li><a href="placement.php" class="active"><i class="uil uil-comments"></i><span class="link-name">Placement</span></a></li>
                <li><a href="registrations.php"><i class="uil uil-chart"></i><span class="link-name">Registrations</span></a></li>
                <li><a href="contact.php"><i class="uil uil-files-landscapes"></i><span class="link-name">Contact</span></a></li>
            </ul>
        </div>
    </nav>

    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <div class="search-box">
                <i class="uil uil-search"></i>
                <input type="text" placeholder="Search here...">
            </div>
        </div>

        <div class="dash-content">
            <div class="data-table">
                <div class="title">
                    <i class="uil uil-table"></i>
                    <span class="text">Placement Applications</span>
                </div>
                <table id="placementTable" class="display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Address</th>
                            <th>Education</th>
                            <th>Companies</th>
                            <th>Field Name</th>
                            <th>CV</th>
                            <th>Applied At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($placements as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['first_name']) ?></td>
                            <td><?= htmlspecialchars($row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['service']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td><?= htmlspecialchars($row['education']) ?></td>
                            <td><?= htmlspecialchars($row['companies']) ?></td>
                            <td><?= htmlspecialchars($row['field_name']) ?></td>
                            <td><a href="<?= htmlspecialchars($row['cv_path']) ?>" target="_blank">View CV</a></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#placementTable').DataTable();
        });
    </script>
</body>
</html>
