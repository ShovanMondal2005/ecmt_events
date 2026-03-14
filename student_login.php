<?php
session_start();
require "database_connect/db_connect.php";

if (isset($_POST['login'])) {
  $mail = trim($_POST['mail']);
  $password = $_POST['password'];

  if (preg_match('/^ECMT\//', $password)) { // match password
    // valid
  } else {
    echo "<script>
    alert('Enter valid password (ex : ECMT/abc)!!!');
    window.history.back();
    </script>";
    exit();
  }

  //check gmail is valid or not valid
  if (preg_match('/^ecmt-\d{2}-\d{3}@ecmt\.in$/', $mail)) {
    // '$'  indicates that string is end . and this string set at the end and
    //   'i' indicates that string is case sensitive

    //it is valid  
  } else {
    echo "<script>alert('Please enter valid email (ex: ecmt-28-012@ecmt.in)');
          window.history.back()</script>";
    exit();
  }

  //check password is valid or not valid
  $sql = ("SELECT * FROM users WHERE email = '$mail' AND role = 'student' ");
  $result = $conn->query($sql);

  if ($result->num_rows === 1) {
    // check number of row 1 or not . if 1 then check password if not then go to register 
    $row = $result->fetch_assoc();
    $hashed_password = $row['password'];

    if (password_verify($password, $hashed_password)) { // user password are match or not
      $_SESSION['student_id'] = $row['id'];
      $_SESSION['student_mail'] = $row['email'];
      $_SESSION['student_name'] = $row['name'];
      $_SESSION['student_role'] = $row['role'];

      header("location: student_dashboard.php");
      exit();
    }
    //if not match
    else {
      echo "<script>alert('Incorrect password !!!!');
      window.history.back();</script>";

      exit();
    }
  } else { // if not 1 then go to register 
    echo "<script>
    alert('No account found with that email . please register first!!!');
    window.history.back();
    </script>";
    exit();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login - College RMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="icon" type="image/png" href="all_image/college_logo.jpg"> <!-- -->
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      flex-direction: column;
      min-height: 100vh;

      margin: 0;
      padding: 0;
      background-image: url('all_image/sports_background.jpeg');
      background-size: cover;

    }

    /* Navbar */
    nav {
      background: #2c3e50;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
    }

    nav .logo {
      font-size: 1.4rem;
      font-weight: bold;
    }

    nav .user {
      font-size: 1rem;
    }

    /* Login Section */
    .login-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-box {
      background: #fff;
      padding: 30px 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      background-color: rgba(255, 255, 255, 0.7);
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    .login-box label {
      font-size: 0.9rem;
      color: #333;
      margin-bottom: 5px;
      display: block;
    }

    .login-box input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      background: #2c3e50;
      /* #1abc9c;*/
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s;
    }

    .login-box button:hover {
      background: #34495e;
      /* #16a085;*/
    }

    .login-box .links {
      text-align: center;
      margin-top: 15px;
    }

    .login-box .links a {
      text-decoration: none;
      color: #2c3e50;
      /* #1abc9c;*/
      font-size: 0.9rem;
      margin: 0 5px;
    }

    .login-box .links a:hover {
      text-decoration: underline;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
    }

    .logo {
      letter-spacing: 2px;
    }

    @media (max-width: 768px) {
      /* nav {
                flex-direction: row;
                align-items: flex-start;
            }

            nav .user {
                margin-top: 8px;
            } */

      .login-container {
        height: auto;
        width: 500px;

      }

      .login-box input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 0.8rem;
      }

    }
  </style>
</head>

<body>
  <marquee behavior="scroll" direction="left" style="background-color: yellow;color:blue;font-size:large;margin:0;">
    Eminent College of Management and Technology is organizing its Annual Sports Meet
    to promote physical fitness, teamwork, and discipline among students.
    All students are encouraged to actively participate in various indoor and outdoor sports activities
    for their overall development and sportsmanship.🥎🤾‍♂️🎾🏏🏏🏏🏏🏸🏸🏸🏸🏸⚽⚽⚽⚽
  </marquee>

  <nav style="height: auto;width:100%; background-color:blue;display:flex;align-items:center;justify-content:space-between;margin:0;padding:5x 0;">
    <img src="all_image/college_logo.jpg" style="height: 50px;width:60px;border-radius:50%;margin-left:20px;">
    <div style="height:auto;width:120px;display:flex;align-items:center;justify-content:space-between;">
      <img src="all_image/sports.jpg" style="height: 50px;width:60px;border-radius:50%;">
      <img src="all_image/meeting_logo.png" style="height: 50px;width:60px;border-radius:50%;">
    </div>
    <p style="font-size: large; color:white;margin-right:20px;">Date:<?php echo date("d-m-Y"); ?></p>
  </nav>

  <!-- Login Section -->
  <div class="login-container">
    <div class="login-box">
      <h2>Student Login</h2>
      <form action="student_login.php" method="POST">
        <label for="mail">College Email id</label>
        <input type="text" id="mail" name="mail" placeholder="ex: ecmt-28-012@ecmt.in" required>

        <label>Password</label>
                <div style="position: relative; width: 100%;">
                    <input type="password" id="t_password" name="password"
                        placeholder="Enter Password (Ex: ECMT/abc)" required
                        style="width:100%; padding-right:20px;">

                    <!-- Show/Hide icons -->
                    <i class="fa-solid fa-eye" id="showPass"
                        style="position:absolute; right:30px; top:50%; transform:translateY(-70%); cursor:pointer;"></i>
                    <i class="fa-solid fa-eye-slash" id="hidePass"
                        style="position:absolute; right:30px; top:50%; transform:translateY(-70%); cursor:pointer; display:none;"></i>
                </div>

        <button type="submit" name="login">Login</button>
      </form>
      <div class="links">
        <a href="#">Forgot Password?</a> |
        <a href="main_dashboard.php">Back to Home</a>
        <br><br>
        <p>Don't have an account ? <b><u><a href="student_register.php">Register Now </a></u></b></p>

      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Eminent College of Management and Technology | All Rights Reserved</p>
  </footer>

</body>
<script>
const password = document.getElementById('t_password');
const showPass = document.getElementById('showPass');
const hidePass = document.getElementById('hidePass');

showPass.addEventListener('click', function(){
    password.type = 'text';
    showPass.style.display = 'none';
    hidePass.style.display = 'inline';
});

hidePass.addEventListener('click', function(){
    password.type = 'password';
    hidePass.style.display = 'none';
    showPass.style.display = 'inline';
});
</script>

</html>