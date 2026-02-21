    <?php
    $host = "localhost";
    $db = "student_db";
    $user = "root";
    $pass = "";

    // Create DB connection
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $cvName = $_FILES['cv']['name'];
    $cvTmp = $_FILES['cv']['tmp_name'];
    $cvPath = "Admin/uploads/" . basename($cvName);

    if (move_uploaded_file($cvTmp, $cvPath)) {
        // Get form data
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $phone = $_POST['phone'];
        $service = $_POST['service'];
        $address = $_POST['address'];
        $degree = $_POST['degree'];
        $companies = $_POST['companies'];
        $field = $_POST['field'];

        $stmt = $conn->prepare("INSERT INTO placement (first_name, last_name, phone, service, address, degree, companies, field, cv)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $firstName, $lastName, $phone, $service, $address, $degree, $companies, $field, $cvPath);

        if ($stmt->execute()) {
            echo "<script>alert('Application Successfull!.');window.location.href='plasment.html';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "<script>alert('Failed to Application...!.');window.location.href='placement_apply.html';</script>";
        
    }

    $conn->close();
    ?>
