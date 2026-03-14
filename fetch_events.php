<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$t_name = $_SESSION['teacher_name'];

// echo '<pre>';
// print_r($_SESSION);
// exit;

require "database_connect/db_connect.php";
$sql = "SELECT * FROM create_event ORDER BY e_datetime ASC";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetch events</title>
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



        .event-container {

            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 110px;
        }

        .event_card {
            position: relative;
            height: 320px;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            padding-right: 15px;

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
            transition: max-height 0.4s ease;

            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            padding-bottom: 15px;
        }

        /* if it expanded then any data should't truncate  */
        .event-desc.expanded {
            white-space: normal;
            overflow: visible;
            max-height: none;
        }

        /* Button Row */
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

        /* Individual buttons */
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
    <div class="event-container">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="event_card" style="background-image: url('event_posters/<?php echo $row['e_poster']; ?>');">
                <div class="overlay"></div>
                <?php
                $type_id = $row['type_id'];
                $typeRes = $conn->query("SELECT type_name FROM event_types WHERE type_id=$type_id");
                $row1 = $typeRes->fetch_assoc();
                ?>

                <div class="content">
                    <h3 style="padding-bottom: 15px;"><?php echo $row['e_name']; ?></h3>

                    <p><b>Type :</b> <?php echo $row1['type_name']; ?></p>
                    <p><b>Date :</b> <?php echo date("D-M-Y, h:i A", strtotime($row['e_datetime'])); ?></p>
                    <p><b>Venue :</b> <?php echo $row['e_venue']; ?></p>

                    <div class="event-desc"
                        data-short="<?php echo htmlspecialchars(substr($row['e_description'], 0, 80) . '...'); ?>"
                        data-full="<?php echo htmlspecialchars($row['e_description']); ?>">
                        <b>Description :</b>
                        <?php echo substr($row['e_description'], 0, 80); ?>...
                    </div>


                    <!-- Buttons row -->
                    <div class="btn-row">
                        <button class="btn read"
                            onclick="toggleDesc(this)">
                            Read More
                        </button>

                        <?php if (isset($_SESSION['teacher_role']) && $_SESSION['teacher_role'] == 'teacher') { ?>
                            <a href="edit_event.php?id=<?php echo $row['e_id']; ?>" class="btn edit">Edit</a>
                        <?php } ?>

                        <a href="delete_event.php?id=<?php echo $row['e_id']; ?>"
                            class="btn delete"
                            onclick="return confirm('Are you sure want to delete ?')">
                            Delete
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <script>
        function toggleDesc(btn) {

            // CORRECT class name
            let card = btn.closest('.event_card');
            let desc = card.querySelector('.event-desc');

            let shortText = desc.getAttribute('data-short');
            let fullText = desc.getAttribute('data-full');

            if (!desc.classList.contains('expanded')) {
                // EXPAND
                desc.classList.add('expanded');
                desc.innerHTML = "<b>Description :</b> " + fullText;
                btn.innerText = "Hide";

                // smooth scroll to bottom of card
                setTimeout(() => {
                    card.scrollIntoView({
                        behavior: "smooth",
                        block: "end"
                    });
                }, 200);

            } else {
                // COLLAPSE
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