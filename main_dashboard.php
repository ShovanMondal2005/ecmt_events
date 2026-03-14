<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main dashboard</title>
    <link rel="icon" type="image/png" href="all_image/college_logo.jpg"> <!-- -->
    <style>
        body{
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
            max-width: 1100px;
            max-height: 250px;
            margin: 40px auto;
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
            background:rgba(255,255,255,0.7);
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
    </nav>
    <div class="container">

        <div class="card">
            <h3>Student Login</h3>
            <p>Login with your College mail and password to get sports and event information.</p>
            <a href="student_login.php">Login</a>
            
        </div>

        <div class="card">
            <h3>Teacher Login</h3>
            <p>Teachers can create sports & events and manage it & see and manage the student registration.</p>
            <a href="teacher_login.php">Login</a>
            
        </div>

        <div class="card">
            <h3>Upcoming Events</h3>
            <p>You can see the upcoming events.It help you prepare for upcoming events.</p>
            <a href="upcoming_event.php">See more</a>
        </div>

        <div class="card">
            <h3>Notice / Announcements</h3>
            <p>You can see the notice or Announcements of events.It can be change date or other .</p>
            <a href="view_notice.php">Check</a>
        </div>
    </div>
</body>

</html>