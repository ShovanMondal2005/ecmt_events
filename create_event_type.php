<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$t_name = $_SESSION['teacher_name'];
require "database_connect/db_connect.php";

if (isset($_POST['add'])) {
    $type_name = $_POST['type_name'];

    $sql = "INSERT INTO event_types(type_name) VALUES('$type_name')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create event type</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="all_image/college_logo.jpg"> <!-- -->

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;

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
            width: 70%;
            margin: 40px auto;

            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 150px;
        }

        /* Add Form */
        .add-form {
            background: #ffffff;
            padding: 20px;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
            text-align: center;
        }

        .add-form h2 {
            margin-bottom: 15px;
            color: #2c3e50;
            text-align: center;
        }

        .add-form input {
            width: 96%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
        }

        .add-form input:focus {
            border-color: #3498db;
        }

        .add-form button {
            width: 90%;
            padding: 10px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        .add-form button:hover {
            background: #219150;
        }

        .table-container {
            max-height: 200px;
            /* fixed height */
            overflow-y: auto;
            /* vertical scroll */
            border: 1px solid #ccc;
        }

        /* optional: table width fix */
        .styled-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* optional: sticky header */
        .styled-table th {
            position: sticky;
            top: 0;
            background: #2c3e50;
            color: white;
            height: 20px;

        }

        /* Table */


        .styled-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .styled-table tr:hover {
            background: #f2f6fa;
        }

        /* Action Buttons */
        .edit-btn {
            background: #3498db;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
            font-size: 13px;
        }

        .edit-btn:hover {
            background: #2980b9;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: #c0392b;
        }
         @media (max-width: 320px) {
            .container {
            width: 80%;}

            .add-form {
            background: #ffffff;
            padding: 20px;
            width: 320px;}

            .add-form input {
            width: 80%;}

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

        <!-- Add Event Type Form -->
        <form method="POST" class="add-form">
            <h2>Add Event Type</h2>
            <input type="text" name="type_name" placeholder="Enter Event Type" required>
            <button type="submit" name="add">Add Type</button>
        </form>
        <div class="table-container" style="background-color: rgba(255,255,255,0.7);">
            <!-- Event Type Table -->
            <table class="styled-table">
                <tr>
                    <th>ID</th>
                    <th>Event Type</th>
                    <th>Action</th>
                </tr>

                <?php
                $result = mysqli_query($conn, "SELECT * FROM event_types ORDER BY type_id ASC");
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['type_id']; ?></td>
                        <td><?php echo $row['type_name']; ?></td>
                        <td>
                            <a class="edit-btn" href="edit_type.php?id=<?php echo $row['type_id']; ?>">Edit</a>
                            <a class="delete-btn" href="delete_type.php?id=<?php echo $row['type_id']; ?>"
                                onclick="return confirm('Are you sure want to delete ?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</body>


</body>

</html>