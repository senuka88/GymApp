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
$position = $_POST['position'];
$join = $_POST['join'];
$program = $_POST['program'];


if (empty(trim($fullname))) {
    echo "<script>alert('Please enter your full name.'); window.history.back();</script>";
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

if (empty(trim($DOB))) {
    echo "<script>alert('Please enter your date of birth.'); window.history.back();</script>";
    exit;
}

if (empty(trim($telephone)) || !preg_match('/^[0-9]{10}$/', $telephone)) {
    echo "<script>alert('Please enter a valid 10-digit telephone number.'); window.history.back();</script>";
    exit;
}

if (empty(trim($gender))) {
    echo "<script>alert('Please select your gender.'); window.history.back();</script>";
    exit;
}

if (empty(trim($position))) {
    echo "<script>alert('Please enter your position.'); window.history.back();</script>";
    exit;
}

if (empty(trim($join))) {
    echo "<script>alert('Please enter your joining date.'); window.history.back();</script>";
    exit;
}

if (empty(trim($program))) {
    echo "<script>alert('Please select a program.'); window.history.back();</script>";
    exit;
}

// SQL INSERT query
$query = "INSERT INTO employees
(fullname, address, dob, telephone, email1, enterpass, gender, position, join_date, program) 
VALUES 
('$fullname', '$address', '$DOB', '$telephone', '$email1', '$enterpass', '$gender', '$position', '$join', '$program')";

// Execute query
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Employee Registration successful!'); window.location.href = 'Empreg.php';</script>";
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}


mysqli_close($conn);
?>
