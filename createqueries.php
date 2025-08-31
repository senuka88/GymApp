<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FitZone Fitness</title>
  <link rel="stylesheet" href="createqueries.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
</head>

<body>
  <header class="header">
    <a href="#" class="logo"><i class="fas fa-dumbbell"></i> Fitzone Fitness</a>
    <nav class="navbar">
      <a href="userinterface.php">Home</a>
      <a href="index2about.php">About Us</a>
      <a href="index3programs.php">Programs</a>
      <a href="planspricing2.php">Plans</a>
      <a href="blogsarticles.php">Blogs</a>
      <a href="#">|</a>
      <a href="createqueries.php" class=" navbtn">Create Queries</a>
      <a href="index.php" class="navbtn logoutbutton">Logout</a>

    </nav>

  </header>


<section style="padding: 2rem;">
  <h2> Create Queries</h2>
  <form action="createqueriesprocess.php" method="POST" >
    <label>Query Name</label><br>
    <input type="text" name="title" class="querydescription"><br><br>

    <label>Query Description</label><br>
    <textarea type="text" name="querydescription" class="querydescription"> </textarea>

    <button  type="submit" class="Submitbutton"> Submit Queries</button>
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
