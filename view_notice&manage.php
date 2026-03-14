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

// Handle delete
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM notices WHERE id = ? AND teacher_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $del_id, $teacher_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: view_notice.php");
    exit();
}

// Fetch notices
$sql = "SELECT * FROM notices WHERE teacher_id = ? ORDER BY publish_date DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Published Notices</title>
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

        h1 {
            text-align: center
        }

        .notice-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
            margin-top: 70px;
            margin-left: 15px;
            margin-right: 15px;
        }

        .notice-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
            padding: 20px;
            max-height: 240px;
            overflow: hidden;
            transition: .4s;
        }

        .notice-card.expanded {
            max-height: 500px;
            overflow: auto;
        }

        .notice-card h3 {
            margin: 0;
            color: #007bff
        }

        .publish-date {
            font-size: 12px;
            color: #777;
            margin: 5px 0
        }

        .notice-desc {
            margin-top: 10px
        }

        .btn-row {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
        }

        .btn {
            padding: 6px 12px;
            font-size: 13px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
        }

        .read {
            background: #2196f3
        }

        .edit {
            background: #4caf50
        }

        .delete {
            background: #f44336
        }

        .btn:hover {
            opacity: .9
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

    <h1>Published Notices</h1>

    <div class="notice-container">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="notice-card">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <div class="publish-date">
                    <?= date("d M Y, h:i A", strtotime($row['publish_date'])) ?>
                </div>

                <div class="notice-desc"
                    data-short="<?= htmlspecialchars(substr($row['description'], 0, 80)) . '...' ?>"
                    data-full="<?= htmlspecialchars($row['description']) ?>">
                    <?= htmlspecialchars(substr($row['description'], 0, 80)) ?>...
                </div>

                <div class="btn-row">
                    <button class="btn read" onclick="toggleDesc(this)">Read More</button>
                    <a href="edit_notice.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                    <a href="?delete_id=<?= $row['id'] ?>" class="btn delete"
                        onclick="return confirm('Delete this notice?')">Delete</a>
                </div>
            </div>
        <?php } ?>
    </div>

    <script>
        function toggleDesc(btn) {
            let card = btn.closest('.notice-card');
            let desc = card.querySelector('.notice-desc');

            if (!card.classList.contains('expanded')) {
                card.classList.add('expanded');
                desc.innerHTML = desc.dataset.full;
                btn.innerText = "Hide";
            } else {
                card.classList.remove('expanded');
                desc.innerHTML = desc.dataset.short;
                btn.innerText = "Read More";
            }
        }
    </script>

</body>

</html>