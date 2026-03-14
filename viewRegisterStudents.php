<?php
session_start();


if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$t_name = $_SESSION['teacher_name'];
require "database_connect/db_connect.php";

$sql = "SELECT 
            ce.e_id,
            ce.e_name,
            ce.e_datetime,
            u.id AS student_id,
            u.name AS student_name,
            u.email,
            u.phone
        FROM create_event ce
        JOIN event_registration er ON er.event_id = ce.e_id
        JOIN users u ON u.id = er.student_id
        ORDER BY ce.e_datetime ASC";

$result = mysqli_query($conn, $sql);

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[$row['e_id']]['event_name'] = $row['e_name'];
    $events[$row['e_id']]['event_date'] = $row['e_datetime'];
    $events[$row['e_id']]['students'][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registered Students</title>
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
            top: 23px;
            left: 0;
            width: 100%;
            z-index: 999;
        }
        .user-fixed {
            position: fixed;
            top: 70px;
            /* marquee + nav height */
            left: 0;
            width: 100%;
            z-index: 998;
        }
        .container{
            
            margin-top: 110px;
        }

        .event-card {
            background: rgba(255,255,255,0.7);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 20px;
        }

        .event-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            margin-bottom: 15px;
            padding-bottom: 10px;
        }

        .event-header h2 {
            margin: 0;
            color: #333;
        }

        .event-header span {
            color: #777;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .delete-btn {
            background: #dc3545;
            color: #fff;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: #b52a37;
        }

        .no-data {
            text-align: center;
            color: #888;
            padding: 20px;
        }
    </style>
</head>

<body>
    <marquee class="marquee-fixed" behavior="scroll" direction="left" style="background-color: yellow;color:blue;font-size:large;margin:0;">
        Eminent College of Management and Technology is organizing its Annual Sports Meet
        to promote physical fitness, teamwork, and discipline among students.
        All students are encouraged to actively participate in various indoor and outdoor sports activities
        for their overall development and sportsmanship.🥎🤾‍♂️🎾🏏🏏🏏🏏🏸🏸🏸🏸🏸⚽⚽⚽⚽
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
    <div class="user-fixed" style="height:30px; display:flex; justify-content:center; align-items:center;background-color:rgba(255, 255, 255, 0.80)">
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

    <h1>Event-wise Registered Students</h1>
    <div class="container">
        <?php if (!empty($events)) { ?>
            <?php foreach ($events as $event_id => $event) { ?>
                <div class="event-card">
                    <div class="event-header">
                        <h2><?php echo htmlspecialchars($event['event_name']); ?></h2>
                        <span><b><h3><?php echo date("d M Y, h:i A", strtotime($event['event_date'])); ?></h3></b></span>
                    </div>

                    <table>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>

                        <?php foreach ($event['students'] as $student) { ?>
                            <tr>
                                <td><?php echo $student['student_id']; ?></td>
                                <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td>
                                    <a
                                        class="delete-btn"
                                        href="delete_registration_student.php?event_id=<?php echo $event_id; ?>&student_id=<?php echo $student['student_id']; ?>"
                                        onclick="return confirm('Are you sure you want to remove this student from the event?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    </table>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="no-data">No registrations found.</div>
        <?php } ?>
    </div>
</body>

</html>