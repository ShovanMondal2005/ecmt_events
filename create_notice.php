<?php
session_start();
require "database_connect/db_connect.php";

// Teacher login check
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$t_name = $_SESSION['teacher_name'];

$msg = "";

// Handle form submission
if (isset($_POST['publish'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $date = date("Y-m-d H:i:s");

    if ($title == "" || $description == "") {
        $msg = "All fields are required!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO notices (teacher_id, title, description, publish_date) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $teacher_id, $title, $description, $date);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $msg = "Notice published successfully!";
        echo "<script>alert('Notice published successfully!!👍👍')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Publish Notice / Announcement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="all_image/college_logo.jpg"> <!-- -->
    <style>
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

        .user-fixed {
            position: fixed;
            top: 75px;
            /* marquee + nav height */
            left: 0;
            width: 100%;
            z-index: 998;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            padding: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin: 12px 0 5px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            height: 120px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            opacity: 0.9;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
        }

        .error {
            color: red;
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
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket" style="color: #fff;padding-left:10px;"></i>
            </a>
        </div>
    </nav>
    <div class="user-fixed" style="height:30px; width:100%; display:flex; justify-content:center; align-items:center;background-color:rgba(255, 255, 255, 0.80);">
        <p style="
        
        font-size:20px;
        font-weight:bold;
        margin:0;
        background: linear-gradient(to bottom, #ff69b4, #1e90ff); /* pink top, blue bottom */
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align:center;
    ">
            Hi, <?php echo $t_name; ?>
        </p>
    </div>

    <div class="container">
        <h2>Publish Notice / Announcement</h2>

        <?php if ($msg != ""): ?>
            <div class="message <?php echo (strpos($msg, 'required') !== false) ? 'error' : ''; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="title">Notice Title</label>
            <input type="text" id="title" name="title" placeholder="Enter notice title" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Write notice content..." required></textarea>

            <input type="submit" name="publish" value="Publish">
        </form>
    </div>

</body>

</html>