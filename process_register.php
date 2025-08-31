<?php
require "dbconnect.php";

$fullname = $_POST['fullname'];
$address = $_POST['address'];
$DOB = $_POST['DOB'];
$telephone = $_POST['telephone'];
$email1 = $_POST['email1'];
$enterpass = $_POST['enterpass'];
$confirmpass = $_POST['confirmpass'];
$gender = $_POST['gender'];
$program = $_POST['program'];
$payment_plan = $_POST['payment_plan'];
$services = isset($_POST['services']) ? implode(", ", $_POST['services']) : "";


if (empty(trim($fullname))) {
    echo "<script>alert('Please enter your full name.'); window.history.back();</script>";
    exit;
}

if (empty(trim($address))) {
    echo "<script>alert('Please enter your address.'); window.history.back();</script>";
    exit;
}

if (empty(trim($DOB))) {
    echo "<script>alert('Please enter your date of birth.'); window.history.back();</script>";
    exit;
}

if (empty(trim($email1)) || !filter_var($email1, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
    exit;
}

if (empty(trim($enterpass)) || strlen($enterpass) < 6) {
    echo "<script>alert('Password must be at least 6 characters long.'); window.history.back();</script>";
    exit;
}

if ($enterpass !== $confirmpass) {
    echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
    exit;
}

if (strlen($fullname) > 100) {
    echo "<script>alert('Full name is too long!'); window.history.back();</script>";
    exit;
}

if (strlen($address) > 255) {
    echo "<script>alert('Address is too long!'); window.history.back();</script>";
    exit;
}

// SQL INSERT
$query = "INSERT INTO users 
(fullname, address, dob, telephone, email, password, gender, program, payment_plan, services) 
VALUES 
('$fullname', '$address', '$DOB', '$telephone', '$email1', '$enterpass', '$gender', '$program', '$payment_plan', '$services')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Registration successful!'); window.location.href = 'regform.php';</script>";
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}

mysqli_close($conn);
?>
