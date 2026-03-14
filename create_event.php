<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$t_name = $_SESSION['teacher_name'];
require "database_connect/db_connect.php";

/* success message after redirect */
if (isset($_GET['success'])) {
    echo "<script>alert('Event created successfully 👍');</script>";
}

if (isset($_POST['create_event'])) {
    $event_name = $_POST['event_name'];
    $type_id = $_POST['type_id'];
    $event_datetime = $_POST['event_datetime'];
    $event_venue = $_POST['venue'];
    $event_description = $_POST['description'];

    /* poster upload */
    $poster_name = $_FILES['poster']['name'];
    $poster_tmp  = $_FILES['poster']['tmp_name'];

    $folder = "event_posters/";
    $new_name = time() . "_" . $poster_name;

    move_uploaded_file($poster_tmp, $folder . $new_name);
    $sql = "SELECT e_name FROM create_event ";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    if ($row['e_name'] == $event_name) {
        echo "<script>alert('This Event already created ⚠️⚠️')</script>";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO create_event (e_name,type_id,e_datetime,e_venue,e_description,e_poster)
   VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sissss", $event_name, $type_id, $event_datetime, $event_venue, $event_description, $new_name);
        echo "<script>alert('Event created successfully 👍👍👍👍👍')</script>";
        $stmt->execute();
        // $sql = "INSERT INTO create_event(e_name,type_id,e_datetime,e_venue,e_description,e_poster) 
        //         VALUES ('$event_name','$type_id','$event_datetime','$event_venue','$event_description','$new_name')";
        // if ($conn->query($sql) == true) {
        //     header("Location: create_event.php?success=1");
        //     exit();
        // }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="all_image/college_logo.jpg"> <!-- -->
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background-image: url('all_image/sports_background.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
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


        .event-card {
            width: 420px;
            background: rgba(255, 255, 255, 0.9);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            top: 15px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 110px;
        }

        .event-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
            margin-top: 12px;
            display: block;
            color: #34495e;
        }

        input,
        select,
        textarea {
            width: 100%;
            margin-top: 5px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        textarea {
            resize: none;
            height: 90px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        .file-input {
            padding: 5px;
            background: #f2f2f2;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #3498db;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2980b9;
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

    <div class="event-card">
        <h2>Create Event</h2>

        <form method="post" action="" enctype="multipart/form-data">

            <label>Event Name</label>
            <input type="text" name="event_name" placeholder="Enter event name" required>

            <label>Type</label>
            <select name="type_id" required>
                <option value="">--Select type name--</option>
                <?php
                $sql = "SELECT * FROM event_types";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                ?>
                    <option value="<?php echo $row['type_id'] ?>">
                        <?php echo $row['type_name'] ?>
                    </option>
                <?php
                }
                ?>
            </select>

            <label>Date & Time</label>
            <input type="datetime-local" name="event_datetime" required>

            <label>Venue</label>
            <input type="text" name="venue" placeholder="Enter venue" required>

            <label>Description</label>
            <textarea name="description" placeholder="Enter event details..." required></textarea>

            <label>Upload Poster</label>
            <input type="file" name="poster" class="file-input" accept="image/*">

            <button type="submit" name="create_event">Create Event</button>
        </form>
    </div>

</body>

</html>