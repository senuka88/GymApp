<?php

require "dbconnect.php";

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM employees WHERE id = $delete_id";
    if ($conn->query($delete_query) === TRUE) {
        echo "<script>alert('Employee deleted successfully!'); window.location.href = 'viewemployees.php';</script>";
    } else {
        echo "<script>alert('Error deleting employee: " . $conn->error . "'); window.history.back();</script>";
    }
}

$sql = "SELECT * FROM employees";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Users - FitZone</title>
  <link rel="stylesheet" href="viewusers.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>

</head>
<body>
  <header class="header">
    <a href="#" class="logo"><i class="fas fa-dumbbell"></i> Fitzone Fitness</a>
    <nav class="navbar">
      <a href="admininterface.php">Home</a>
      <a href="viewemployees.php">View Employees</a>
      <a href="viewusers.php">View Users</a>
      <a href="aboutusadmin.php"> About Us</a>
      <a href="createblogs.php"> Create Blogs</a>
      <a href="#">|</a>
      <a href="viewqueries.php" class="nav-btn"> View Queries</a>
      <a href="AddAdmin.php" class="nav-btn"> Add Admins</a>
      <a href="Empreg.php" class="nav-btn"> Employee Registration</a>
      <a href="index.php" class="nav-btn logout-btn">Logout</a>
    </nav>
  </header>

  <main class="main-content">
    <h2>Current Employees</h2>
    <table class="user-table">
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Address</th>
        <th>Date Of Birth</th>
        <th>Telephone</th>
        <th>Email</th>
        <th>Password</th>
        <th>Gender</th>
        <th>Position</th>
        <th>Joined Date</th>
        <th>Program</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                 <td>{$row['id']}</td>
                 <td>{$row['fullname']}</td>
                 <td>{$row['address']}</td>
                 <td>{$row['DOB']}</td>
                 <td>{$row['telephone']}</td>
                 <td>{$row['email1']}</td>
                 <td>{$row['enterpass']}</td>
                 <td>{$row['gender']}</td>
                 <td>{$row['position']}</td>
                 <td>{$row['join_date']}</td>
                 <td>{$row['program']}</td>
                 <td>{$row['created_at']}</td>
                 <td><a href='viewemployees.php?delete_id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this employee?\");'>Delete</a></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='13'>No employees found.</td></tr>";
      }
      $conn->close();
      ?>
    </table>
  </main>

  <footer class="footer">
    <div class="footer-content">
  
      <div class="footerlogo">
        <a href="#">
          <img src="Logo.jpg" alt="Fitzone Logo" class="logoimg" />
        </a>
      </div>
  
      <div class="footerlinks">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="index3.php">Programs</a></li>
          <li><a href="blogs.php">Blogs</a></li>
        </ul>
      </div>
  
      <div class="footercontactinfo">
        <p><strong>Contact Us:</strong></p>
        <p>Phone: +94-567-890</p>
        <p>Email: <a href="mailto:info@fitzone.com">info@fitzone.com</a></p>
        <p>Address: 22 Ranawatha Lane, Mawaththa City, Kurunegala</p>
      </div>
  
      <div class="footersocialicon">
        <a href="#" class="icons social-icon"><i class="fab fa-facebook-f"> Fitzone</i></a>
        <a href="#" class="icons social-icon"><i class="fab fa-instagram"> Fitzone </i></a>
        <a href="#" class="icons social-icon"><i class="fab fa-youtube"> Fitzone Fitness</i></a>
      </div>
    </div>
  
    <p class="text">&copy; 2025 Fitzone Fitness. All Rights Reserved.</p>
  </footer>
</body>
</html>
