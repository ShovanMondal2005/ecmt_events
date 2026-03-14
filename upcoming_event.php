<?php
session_start();


require "database_connect/db_connect.php";

// Current datetime
$today = date("Y-m-d H:i:s");

// Fetch only upcoming events
$sql = "SELECT * FROM create_event WHERE e_datetime >= ? ORDER BY e_datetime ASC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $today);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events</title>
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

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .event-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .event_card {
            position: relative;
            height: 350px;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.3));
        }

        .content {
            position: absolute;
            bottom: 25px;
            padding: 18px;
            color: #fff;
            width: 100%;
            z-index: 2;
        }

        .content h3 {
            margin-bottom: 8px;
            font-size: 20px;
        }

        .content p {
            font-size: 14px;
            margin: 4px 0;
        }

        .event-desc {
            margin-top: 10px;
            max-height: 50px;
            overflow: hidden;
            word-wrap: break-word;
            white-space: normal;
            padding-bottom: 15px;
            transition: max-height 0.4s ease;
        }

        .event-desc.expanded {
            white-space: normal;
            overflow: visible;
            max-height: none;
        }

        .btn-row {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn.read {
            background: #2196f3;
            color: white;
        }

        .btn.edit {
            background: #4caf50;
            color: white;
        }

        .btn.delete {
            background: #f44336;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .days-left {
            font-weight: bold;
            margin-top: 5px;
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
            
        </div>
    </nav>

    <h1>Upcoming Events</h1>

    <div class="event-container">
        <?php while ($row = $result->fetch_assoc()) {
            // Event type
            $typeRes = $conn->query("SELECT type_name FROM event_types WHERE type_id=" . $row['type_id']);
            $row1 = $typeRes->fetch_assoc();

            // Days left calculations
            $today_date = new DateTime();
            $event_date = new DateTime($row['e_datetime']);
            $interval = $today_date->diff($event_date);
            $days_left = $interval->format('%r%a'); // total days, negative if past
        ?>
            <div class="event_card" style="background-image: url('event_posters/<?php echo $row['e_poster']; ?>');">
                <div class="overlay"></div>
                <div class="content">
                    <h3><?php echo $row['e_name']; ?></h3>
                    <p><b>Type :</b> <?php echo $row1['type_name']; ?></p>
                    <p><b>Date :</b> <?php echo date("D-M-Y, h:i A", strtotime($row['e_datetime'])); ?></p>
                    <p class="days-left"><b>Days Left :</b> <?php echo ($days_left >= 0) ? $days_left . " day(s)" : "Event Passed"; ?></p>
                    <p><b>Venue :</b> <?php echo $row['e_venue']; ?></p>

                    <div class="event-desc"
                        data-short="<?php echo htmlspecialchars(substr($row['e_description'], 0, 80) . '...'); ?>"
                        data-full="<?php echo htmlspecialchars($row['e_description']); ?>">
                        <b>Description :</b> <?php echo substr($row['e_description'], 0, 80); ?>...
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
            let card = btn.closest('.event_card');
            let desc = card.querySelector('.event-desc');
            let shortText = desc.getAttribute('data-short');
            let fullText = desc.getAttribute('data-full');

            if (!desc.classList.contains('expanded')) {
                desc.classList.add('expanded');
                desc.innerHTML = "<b>Description :</b> " + fullText;
                btn.innerText = "Hide";
                setTimeout(() => {
                    card.scrollIntoView({
                        behavior: "smooth",
                        block: "end"
                    });
                }, 200);
            } else {
                desc.classList.remove('expanded');
                desc.innerHTML = "<b>Description :</b> " + shortText;
                btn.innerText = "Read More";
                card.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }
        }
    </script>

</body>

</html>