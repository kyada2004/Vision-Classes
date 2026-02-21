<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getTableData($conn, $table) {
    $sql = "SELECT * FROM $table LIMIT 7";
    $result = $conn->query($sql);
    $rows = [];

    while($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

$contacts = getTableData($conn, "contacts");
$registrations = getTableData($conn, "registrations");
$users = getTableData($conn, "users");

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <title>Admin Dashboard Panel</title>
</head>

<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image">
                <img src="images/vision.png" alt="">
            </div>
            <span class="logo_name">Vision CLasses</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="index.php">
                        <i class="uil uil-estate"></i>
                        <span class="link-name">Dashboard</span>
                    </a></li>
                <li><a href="admin.php">
                        <i class="uil uil-thumbs-up"></i>
                        <span class="link-name">Admin</span>
                    </a></li>
                <li><a href="user.php">
                        <i class="uil uil-comments"></i>
                        <span class="link-name">User</span>
                    </a></li>
                    <li><a href="placement.php">
                        <i class="uil uil-comments"></i>
                        <span class="link-name">Placement</span>
                    </a></li>
                <li><a href="registrations.php">
                        <i class="uil uil-chart"></i>
                        <span class="link-name">Registrations</span>
                    </a></li>
                <li><a href="contact.php">
                        <i class="uil uil-files-landscapes"></i>
                        <span class="link-name">Content</span>
                    </a></li>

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
                    <span class="text">Users Data</span>
                </div>
                <table id="userTable" class="display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['password']) ?></td> <!-- Shows hashed password -->
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#userTable').DataTable();
    });
    </script>
</body>

</html>