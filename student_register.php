<?php
require "database_connect/db_connect.php";
if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $student_name = $_POST['name'];
    $student_email = trim(($_POST['email']));
    $student_phone = trim(($_POST['phone']));
    $password = trim($_POST['password']);
    $student_role = $_POST['role'];

    //check gmail is valid or not valid
    if (preg_match('/^ecmt-\d{2}-\d{3}@ecmt\.in$/', $student_email)) {
        // '$'  indicates that string is end . and this string set at the end and
        //   'i' indicates that string is case sensitive
        $smail = true;
        //it is valid  
    } else {
        echo "<script>alert('Please enter valid email format(ex: ecmt-28-012@ecmt.in)');
          window.history.back()</script>";
        exit();
    }

    if (!preg_match('/^[0-9]{10}$/', $student_phone)) {
        echo "<script>
    alert('Phone number must be exactly 10 digits!!!');
    window.history.back();
    </script>";
        exit;
    }
    else{$phone = true; }

    if (preg_match('/^ECMT\//', $password)) { // match password
        // valid
        $pass = true;
        $student_password = trim(password_hash($password, PASSWORD_DEFAULT));
    } else {
        echo "<script>
    alert('Enter valid password (ex : ECMT/abc)!!!');
    window.history.back();
    </script>";
        exit();
    }


    if ($smail && $phone && $pass == true) {
        $sql = "INSERT INTO users (id,name,email,phone,password,role) VALUES ('$student_id','$student_name','$student_email','$student_phone','$student_password','$student_role')";
        if ($conn->query($sql) == true) {
            echo "<script>alert('Student registered successfully')</script>";
            header("location: student_login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student register page</title>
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
            background-position: center;
            background-attachment: fixed;

        }

        .marquee-fixed {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .nav-fixed {
            position: fixed;
            top: 20px;
            left: 0;
            width: 100%;
            z-index: 999;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin-top: 30px;
        }

        .card {
            background: rgba(255,255,255,0.7);
            width: 380px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #3498db;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2980b9;
        }

        .login-text {
            text-align: center;
            margin-top: 15px;
        }

        .login-text a {
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>

<body>
    <marquee class="marquee-fixed" behavior="scroll" direction="left" style="background-color: yellow;color:blue;font-size:large;margin:0;">
        Eminent College of Management and Technology is organizing its Annual Sports Meet
        to promote physical fitness, teamwork, and discipline among students.
        All students are encouraged to actively participate in various indoor and outdoor sports activities
        for their overall development and sportsmanship.
    </marquee>

    <nav class="nav-fixed" style="height: auto;width:100%; background-color:blue;display:flex;align-items:center;justify-content:space-between;margin:0;padding:5x 0;">
        <img src="all_image/college_logo.jpg" style="height: 50px;width:60px;border-radius:50%;margin-left:20px;">
        <div style="height:auto;width:120px;display:flex;align-items:center;justify-content:space-between;">
            <img src="all_image/sports.jpg" style="height: 50px;width:60px;border-radius:50%;">
            <img src="all_image/meeting_logo.png" style="height: 50px;width:60px;border-radius:50%;">
        </div>
        <p style="font-size: large; color:white;margin-right:20px;">Date:<?php echo date("d-m-Y"); ?></p>
        <div class="nav-icons" style="width:60px;padding-left:2px;">
            <a href="main_dashboard.php">
                <i class="fa-solid fa-house" style="color: #fff;"></i>
            </a>
            
        </div>
    </nav>    
    <div class="container">
        <div class="card">
            <h2>Student Registration</h2>

            <form method="post" action="">
                <label>Student ID</label>
                <input type="text" name="student_id" placeholder="Ex: ECMT/20/012" required>

                <label>Student Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="ecmt-20-123@ecmt.in" required>

                <label>Phone</label>
                <input type="digit" name="phone" placeholder="enter your number" required>

                <label>Students's password</label>
                <div style="position: relative; width: 100%;">
                    <input type="password" id="t_password" name="password"
                        placeholder="Enter Password (Ex: ECMT/abc)" required
                        style="width:100%; padding-right:20px;">

                    <!-- Show/Hide icons -->
                    <i class="fa-solid fa-eye" id="showPass"
                        style="position:absolute; right:30px; top:50%; transform:translateY(-50%); cursor:pointer;"></i>
                    <i class="fa-solid fa-eye-slash" id="hidePass"
                        style="position:absolute; right:30px; top:50%; transform:translateY(-50%); cursor:pointer; display:none;"></i>
                </div>

                <label>Role</label>
                <input type="text" value="Student" disabled>
                <input type="hidden" name="role" value="student">


                <button type="submit" name="register">Register</button>
                
                <p class="login-text">
                    Already registered? <a href="student_login.php">Login here</a>
                </p>
            </form>
        </div>
    </div>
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