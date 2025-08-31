<?php
require "dbconnect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $mobile_no = trim($_POST['mobile']);

    // Validation
    if (empty(trim($fullname))) {
        echo "<script>alert('Please enter your full name.'); window.history.back();</script>";
        exit;
    }

    if (empty(trim($email)) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
        exit;
    }

    if (empty(trim($password)) || strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.'); window.history.back();</script>";
        exit;
    }

    if (strlen($fullname) > 100) {
        echo "<script>alert('Full name is too long!'); window.history.back();</script>";
        exit;
    }

    if (strlen($mobile_no) > 15) {
        echo "<script>alert('Mobile number is too long!'); window.history.back();</script>";
        exit;
    }

    // Check if email already exists
    $check_email = "SELECT email FROM admin WHERE email = ?";
    $stmt = $conn->prepare($check_email);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists.'); window.location.href='AddAdmin.php';</script>";
        exit;
    }

    // Insert data using prepared statement
    $stmt = $conn->prepare("INSERT INTO admin (fullname, email, password, mobile_no) VALUES (?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssss", $fullname, $email, $password, $mobile_no);

    if ($stmt->execute()) {
        echo "<script>alert('Admin registered successfully!'); window.location.href='AddAdmin.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='AddAdmin.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='AddAdmin.php';</script>";
}
?>
