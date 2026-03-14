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
$student_id = $_SESSION['student_id'];
require "database_connect/db_connect.php";

$sql = "SELECT * FROM create_event ORDER BY e_datetime ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>view and register Events</title>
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

        /* ====== NAV ====== */
        nav {
            background: #0047ab;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        nav img {
            height: 50px;
            width: 60px;
            border-radius: 50%;
        }

        nav p {
            color: white;
            font-size: 16px
        }

        /* ====== marquee, nav , useer fixed ====== */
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
            top: 70px;
            /* marquee + nav height */
            left: 0;
            width: 100%;
            z-index: 998;
        }


        /* ====== EVENT GRID ====== */
        .event-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 30px;
            margin-top: 120px;
        }

        /* ====== EVENT CARD ====== */
        .event-card {
            position: relative;
            height: 350px;
            border-radius: 16px;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .3);
        }

        /* overlay */
        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .85), rgba(0, 0, 0, .3));
        }

        /* register button */
        .register-area {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
        }

        .register-btn,
        .registered-btn {
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }

        .register-btn {
            background: #2196f3;
            color: white;
        }

        .registered-btn {
            background: #2196f3;
            color: white;
            opacity: .6;
            cursor: not-allowed;
        }

        /* content */
        .content {
            position: absolute;
            bottom: 0;
            padding: 18px;
            color: white;
            z-index: 2;
        }

        .content h3 {
            margin-bottom: 10px
        }

        .content p {
            margin: 4px 0;
            font-size: 14px
        }

        /* description */
        .event-desc {
            margin-top: 8px;
            max-height: 50px;
            overflow: hidden;
            transition: .4s;
        }

        .event-desc.expanded {
            max-height: none;
        }

        /* buttons */
        .btn-row {
            margin-top: 10px
        }

        .btn.read {
            background: #00bcd4;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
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

    <nav class="nav-fixed" style="height:40px;width:100%; background-color:blue;display:flex;align-items:center;justify-content:space-between;margin:0;padding:5px 0;">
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
            Hi, <?php echo $student_name; ?>
        </p>
    </div>

    <div class="event-container">

        <?php while ($row = $result->fetch_assoc()) {

            $event_id = $row['e_id'];

            // registration check
            $check = $conn->query(
                "SELECT 1 FROM event_registration 
         WHERE event_id='$event_id' AND student_id='$student_id'"
            );
            $registered = $check->num_rows > 0;

            // event type
            $typeRes = $conn->query(
                "SELECT type_name FROM event_types WHERE type_id=" . $row['type_id']
            );
            $type = $typeRes->fetch_assoc();
        ?>

            <div class="event-card"
                style="background-image:url('event_posters/<?php echo $row['e_poster']; ?>')">

                <div class="register-area">
                    <?php if ($registered) { ?>
                        <button class="registered-btn" disabled>✔ Registered</button>
                    <?php } else { ?>
                        <a href="register_event.php?id=<?php echo $event_id; ?>">
                            <button class="register-btn">Register</button>
                        </a>
                    <?php } ?>
                </div>

                <div class="overlay"></div>

                <div class="content">
                    <h3><?php echo $row['e_name']; ?></h3>
                    <p><b>Type:</b> <?php echo $type['type_name']; ?></p>
                    <p><b>Date:</b> <?php echo date("d M Y, h:i A", strtotime($row['e_datetime'])); ?></p>
                    <p><b>Venue:</b> <?php echo $row['e_venue']; ?></p>

                    <div class="event-desc"
                        data-short="<?php echo htmlspecialchars(substr($row['e_description'], 0, 80) . '...'); ?>"
                        data-full="<?php echo htmlspecialchars($row['e_description']); ?>">
                        <b>Description:</b>
                        <?php echo substr($row['e_description'], 0, 80); ?>...
                    </div>

                    <div class="btn-row">
                        <button class="btn read" onclick="toggleDesc(this)">Read More</button>
                    </div>
                </div>
            </div>

        <?php } ?>

    </div>

    <script>
        function toggleDesc(btn) {
            let card = btn.closest('.event-card');
            let desc = card.querySelector('.event-desc');

            if (!desc.classList.contains('expanded')) {
                desc.classList.add('expanded');
                desc.innerHTML = "<b>Description:</b> " + desc.dataset.full;
                btn.innerText = "Hide";
            } else {
                desc.classList.remove('expanded');
                desc.innerHTML = "<b>Description:</b> " + desc.dataset.short;
                btn.innerText = "Read More";
            }
        }
    </script>

</body>

</html>