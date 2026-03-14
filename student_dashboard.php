<?php
session_start();
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student dashboard</title>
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

        /* Main Content */
        .container {
            flex: 1;
            max-width: 1400px;
            max-height: 230px;
            margin: 50px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;

        }

        .card {
            padding: 30px 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            background: rgba(255, 255, 255, 0.7);
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .card p {
            font-size: 0.9rem;
            margin-bottom: 15px;
            color: #555;
        }

        .card a {
            display: inline-block;
            padding: 10px 20px;
            background: #2c3e50;
            /* #1abc9c*/
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background 0.3s;
        }

        .card a:hover {
            background: #34495e;
            /*#16a085>*/
        }


        /* ✅ Responsive */
        @media (max-width: 768px) {
            /* nav {
                flex-direction: row;
                align-items: flex-start;
            }

            nav .user {
                margin-top: 8px;
            } */

            .container {
                margin: 20px auto;
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .card {
                padding: 20px 15px;


            }

            .user p {
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            /* nav .logo {
                font-size: 1.2rem;
            }

            nav .user {
                font-size: 0.9rem;
            } */

            .card h3 {
                font-size: 1.1rem;
            }

            .card p {
                font-size: 0.8rem;
            }

            .card a {
                padding: 8px 15px;
                font-size: 0.8rem;
            }

            .card a:hover {
                background: #34495e;
                /*#16a085;*/
            }

            .user p {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
    <marquee behavior="scroll" direction="left" style="background-color: yellow;color:blue;font-size:large;margin:0;">
        Eminent College of Management and Technology is organizing its Annual Sports Meet
        to promote physical fitness, teamwork, and discipline among students.
        All students are encouraged to actively participate in various indoor and outdoor sports activities
        for their overall development and sportsmanship.
    </marquee>

    <nav style="height: auto;width:100%; background-color:blue;display:flex;align-items:center;justify-content:space-between;margin:0;padding:5x 0;">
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
    <div class="user" style="height:30px; display:flex; justify-content:center; align-items:center;background-color:rgba(255, 255, 255, 0.80)">
        <p style="
        font-size:20px;
        font-weight:bold;
        margin:0;
        background: linear-gradient(to bottom, #ff69b4, #1e90ff); /* pink top, blue bottom */
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align:center;
    ">
            Hi, <?php echo $student_name; ?>
        </p>
    </div>

    <div class="container">

        <div class="card">
            <h3>view & register events</h3>
            <p>
                Students can view upcoming college events and event details .
                Students can join events 
                One student = one entry per event.
            </p>
            <a href="view&register.php">view&register</a>
        </div>

        <div class="card">
            <h3>My Events</h3>
            <p>
                If registered to any events then Students can view which event they registered.
            </p>
            <a href="showMyEvent.php">Show my event</a>
        </div>

        <div class="card">
            <h3>View Notice / Announcements</h3>
            <p>
                Students can view notice / Announcements which teachers are already created.
            </p>
            <a href="view_notice.php">View Notice</a>
        </div>

        
    </div>
</body>

</html>