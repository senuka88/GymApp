<?php 
session_start();
require "dbconnect.php";

$username = $_POST["username"];
$password = $_POST["password"];

if(empty($username) || empty($password)){
    echo "<script>alert('Please fill in all fields'); window.history.back();</script>";
    exit;
}

// Validate email format
if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format'); window.history.back();</script>";
    exit;
}

// Validate password length
if (strlen($password) < 3) {
    echo "<script>alert('Password must be at least 3 characters long'); window.history.back();</script>";
    exit;
}

$admin = $conn->query("SELECT * FROM `admin` WHERE email='$username' AND password='$password'");
$result = $conn->query("SELECT * FROM users WHERE email='$username' AND password='$password'");
$employee = $conn->query("SELECT * FROM employees WHERE email1='$username' AND enterpass='$password'");

if($result->num_rows == 1){
    $user1=$result->fetch_assoc();
    $_SESSION["user"] = $user1;
    echo "<script>alert('Login successful! Redirecting to user interface...'); window.location.href = 'userinterface.php';</script>";
}else if($admin->num_rows == 1){
    $admin1=$admin->fetch_assoc();
    $_SESSION["admin"] = $admin1;
    echo "<script>alert('Login successful! Redirecting to admin interface...'); window.location.href = 'admininterface.php';</script>";
}else if($employee->num_rows == 1){
    echo "<script>alert('Login successful! Redirecting to employee interface...'); window.location.href = 'employeeinterface.php';</script>";
}else{
    echo "<script>alert('Invalid username or password'); window.history.back();</script>";
}

?>