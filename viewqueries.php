<?php 

require "dbconnect.php";

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM queries WHERE queryid = $delete_id";
    if ($conn->query($delete_query) === TRUE) {
        echo "<script>alert('Query deleted successfully!'); window.location.href = 'viewqueries.php';</script>";
    } else {
        echo "<script>alert('Error deleting query: " . $conn->error . "'); window.history.back();</script>";
    }
}

$sql = "SELECT * FROM queries";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FitZone Fitness</title>
  <link rel="stylesheet" href="viewqueries.css" />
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
      <a href="viewqueries.php" class="navbtn"> View Queries</a>
      <a href="AddAdmin.php" class="navbtn"> Add Admins</a>
      <a href="Empreg.php" class="navbtn"> Employee Registration</a>
      <a href="index.php" class="navbtn logoutbutton">Logout</a>
    </nav>
  </header>
  
  <main class="content">
    <h2>Queries</h2>
    <table class="table">
      <tr>
        <th>Query ID</th>
        <th>Email</th>
        <th>Query Name</th>
        <th>Query Description</th>
        <th>Action</th>
      </tr>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                 <td>{$row['queryid']}</td>
                 <td>{$row['useremail']}</td>
                 <td>{$row['queryname']}</td>
                 <td>{$row['querydescription']}</td>
                 <td><a href='viewqueries.php?delete_id={$row['queryid']}' onclick='return confirm(\"Are you sure you want to delete this query?\");'>Delete</a></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='5'>No queries found.</td></tr>";
      }
      $conn->close();
      ?>
    </table>
  </main>

  <footer class="footer">
    <div class="footerinfo">
  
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

