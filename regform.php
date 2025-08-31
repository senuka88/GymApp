<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gym Registration</title>
  <link rel="stylesheet" href="regform.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
</head>
<body>

<header class="header">
  <a href="#" class="logo"><i class="fas fa-dumbbell"></i> Fitzone Fitness</a>
  <nav class="navbar">
    <a href="index.php">Home</a>
    <a href="index2.php">About Us</a>
    <a href="index3.php">Programs</a>
    <a href="plans.php">Plans</a>
    <a href="blogs.php">Blogs</a>
    <a href="#"> | </a>
    <a href="regform.php" class="navbtn">Register Now</a>
    <a href="login.php" class="navbtn">Login</a>
  </nav>
</header>

<div style="color: red; margin-bottom: 15px;" class="formdata">
  <div class="regform">
    <h2>Gym Membership Registration</h2>

    <form action="process_register.php" method="POST">
      <label>Full Name:</label>
      <input type="text" name="fullname" >

      <label>Address:</label>
      <input type="text" name="address" >

      <label>Date Of Birth:</label>
      <input type="date" name="DOB" >

      <label>Contact Number:</label>
      <input type="tel" name="telephone" >

      <label>Email Address:</label>
      <input type="email" name="email1" >

      <label>Enter Password:</label>
      <input type="password" name="enterpass" >

      <label>Confirm the Password:</label>
      <input type="password" name="confirmpass" >

      <label>Gender:</label>
      <select name="gender" >
        <option value="">Select</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

      <label>Select the Fitness Program:</label>
      <select name="program" >
        <option value="">Select the Program</option>
        <option value="personal">Personalized Training</option>
        <option value="strength">Strength Training</option>
        <option value="cardio">Cardio Programs</option>
        <option value="group">Group Classes</option>
        <option value="zumba">Zumba</option>
        <option value="yoga">Yoga</option>
      </select>

      <label>Select the Payment Plan:</label>
      <select name="payment_plan" >
        <option value="">Select Plan</option>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <option value="Yearly">Yearly</option>
      </select>

      <div class="checkbox">
        <label>Nutrition Counselling or Diet Plans?</label><br><br>
        <input type="checkbox" name="services[]" value="Nutrition Counselling"> Nutrition Counselling<br>
        <input type="checkbox" name="services[]" value="Diet Plans"> Diet Plans
      </div>

      <button type="submit" class="submitbtn"  >Register Now</button>
    </form>
  </div>
</div>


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
