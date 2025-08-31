<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FitZone Fitness</title>
  <link rel="stylesheet" href="createblogs.css" />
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
      <a href="viewqueries.php" class=" navbtn"> View Queries</a>
      <a href="AddAdmin.php" class=" navbtn"> Add Admins</a>
      <a href="Empreg.php" class=" navbtn"> Employee Registration</a>
      <a href="index.php" class="navbtn logoutbutton">Logout</a>
   
    </nav>

  </header>

<section style="padding: 2rem;">
  <h2> Add a New Blog Post</h2>
  <form action="createblogsprocess.php" method="POST" enctype="multipart/form-data">
    <label>Title:</label><br>
    <input type="text" name="title" class="formdata" ><br><br>

    <label>Author:</label><br>
    <input type="text" name="author" class="formdata" ><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="8" cols="60"  class="formdata"></textarea><br><br>

    <label>Add Image:</label><br>
    <input type="file" name="image"  class="formdata" ><br><br>

    <input type="submit" value="Submit Blog">
  </form>
</section>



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

                  </php>
</html>
