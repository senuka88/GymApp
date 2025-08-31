<?php
session_start();

include 'dbconnect.php';

// Handle form submission
$user_email = $_SESSION['user']['email'];
$query_name = $_POST['title'];
$query_description = $_POST['querydescription'];

// Validation
if (empty(trim($query_name))) {
    echo "<script>alert('Please enter a query title.'); window.history.back();</script>";
    exit;
}


if (empty(trim($query_description))) {
    echo "<script>alert('Please enter your query description.'); window.history.back();</script>";
    exit;
}

if (strlen($query_name) > 60) {
    echo "<script>alert('title is too long!');</script>";
    exit;
}

if (strlen($query_description) > 300) {
    echo "<script>alert('description is too long!');</script>";
    exit;
}

if (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format!');</script>";
    exit;
}

$sql = "INSERT INTO queries (`userEmail`, `queryname`, `querydescription`) 
        VALUES ('$user_email', '$query_name', '$query_description')";

// Execute query
if (mysqli_query($conn, $sql)) {
    echo "<script>
        alert('Query submitted successfully!');
        window.location.href = 'createqueries.php'; // Redirect to validation page
    </script>";
    exit;
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    exit;
}

mysqli_close($conn);
?>