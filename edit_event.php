<?php
require "database_connect/db_connect.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM create_event WHERE e_id=$id");
$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit event</title>
    <style>
        .event-form {
            max-width: 500px;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        .event-form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        .event-form input,
        .event-form select,
        .event-form textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .event-form textarea {
            height: 90px;
        }

        .preview {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }

        .btn-update {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #2196f3;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-update:hover {
            background: #1976d2;
        }
    </style>
</head>

<body>
    <form method="post" enctype="multipart/form-data" class="event-form">

        <input type="hidden" name="event_id" value="<?php echo $event['e_id']; ?>">

        <label>Event Name</label>
        <input type="text" name="event_name"
            value="<?php echo $event['e_name']; ?>" required>

        <label>Type</label>
        <select name="type_id" required>
            <?php
            $types = $conn->query("SELECT * FROM event_types");
            while ($row = $types->fetch_assoc()) {
                $selected = ($row['type_id'] == $event['type_id']) ? "selected" : "";
            ?>
                <option value="<?php echo $row['type_id']; ?>" <?php echo $selected; ?>>
                    <?php echo $row['type_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Date & Time</label>
        <input type="datetime-local" name="event_datetime"
            value="<?php echo date('Y-m-d\TH:i', strtotime($event['e_datetime'])); ?>" required>

        <label>Venue</label>
        <input type="text" name="venue"
            value="<?php echo $event['e_venue']; ?>" required>

        <label>Description</label>
        <textarea name="description" required><?php echo $event['e_description']; ?></textarea>

        <label>Current Poster</label>
        <img src="event_posters/<?php echo $event['e_poster']; ?>" class="preview">

        <label>Change Poster (optional)</label>
        <input type="file" name="poster" accept="image/*">

        <button type="submit" name="update_event" class="btn-update">
            Update Event
        </button>

    </form>
    <?php


    if (isset($_POST['update_event'])) {

        $id = $_POST['event_id'];
        $name = $_POST['event_name'];
        $type = $_POST['type_id'];
        $datetime = $_POST['event_datetime'];
        $venue = $_POST['venue'];
        $desc = $_POST['description'];

        // old poster
        $oldPosterRes = $conn->query("SELECT e_poster FROM create_event WHERE e_id=$id");
        $oldPoster = $oldPosterRes->fetch_assoc()['e_poster'];

        // new poster?
        if (!empty($_FILES['poster']['name'])) {
            $poster = time() . "_" . $_FILES['poster']['name'];
            move_uploaded_file($_FILES['poster']['tmp_name'], "event_posters/" . $poster);
        } else {
            $poster = $oldPoster;
        }

        $stmt = $conn->prepare(
            "UPDATE create_event SET
            e_name=?,
            type_id=?,
            e_datetime=?,
            e_venue=?,
            e_description=?,
            e_poster=?
            WHERE e_id=?"
        );

        $stmt->bind_param(
            "sissssi",
            $name,
            $type,
            $datetime,
            $venue,
            $desc,
            $poster,
            $id
        );

        $stmt->execute();
        

        if ($stmt->execute()) {
            header("Location: fetch_events.php?updated=1");
        } else {
            echo "Update Failed!";
        }
    }
    ?>

</body>

</html>