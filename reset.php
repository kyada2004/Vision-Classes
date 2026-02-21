<?php
$servername = "localhost";
$username = "root";
$password = ""; // your DB password
$dbname = "student_db"; // updated database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $conn->real_escape_string($_POST['email']);
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  if ($new_password !== $confirm_password) {
    echo "<script>alert('Password is not match!');window.location.href='reset password.html'</script>". $conn->error;
  }

  // Hash the new password
  //$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

  // Check if the Gmail ID exists in the user table
  $checkUser = "SELECT * FROM users WHERE email = '$email'";
  $result = $conn->query($checkUser);

  if ($result->num_rows > 0) {
    // Update the password
    $update = "UPDATE users SET password='$confirm_password' WHERE email='$email'";
    if ($conn->query($update) === TRUE) {
        echo "<script>alert('Password update successful!'); window.location.href='login page.html';</script>";
    
    } else {
        echo "<script>alert('Error updating password');window.location.href='reset password.html'</script>". $conn->error;
    
    }
  } else {
    echo "<script>alert('Gmail ID not found.');window.location.href='reset password.html';</script>";
  }
}

$conn->close();
?>