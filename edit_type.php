<?php
require "database_connect/db_connect.php";
$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM event_types WHERE type_id=$id")
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit type</title>
    <style>
        .edit-container {
            width: 350px;
            margin: 80px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
            font-family: Arial, sans-serif;
        }

        .edit-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .edit-container label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #34495e;
        }

        .edit-container input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .edit-container input:focus {
            border-color: #3498db;
        }

        .edit-container button {
            width: 100%;
            padding: 10px;
            background: #3498db;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .edit-container button:hover {
            background: #2980b9;
        }

        .cancel-btn {
            display: block;
            text-align: center;
            margin-top: 12px;
            text-decoration: none;
            color: #e74c3c;
            font-size: 14px;
        }

        .cancel-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="edit-container">
        <h2>Edit Event Type</h2>

        <form method="POST" onsubmit="return confirmUpdate()">
            <label>Event Type Name</label>
            <input type="text" name="type_name"
                value="<?php echo $data['type_name']; ?>" required>

            <button type="submit" name="update">Update</button>
            <a onclick =" window.location.href='create_event_type.php'" class="cancel-btn">Cancel</a>
        </form>
    </div>

    <?php
    if (isset($_POST['update'])) {
        $type_name = $_POST['type_name'];

        mysqli_query(
            $conn,
            "UPDATE event_types SET type_name='$type_name' WHERE type_id=$id"
        );
        echo "<script>alert('Data updated successfully!');
         window.location.href = 'create_event_type.php';</script>";
       
    }
    ?>
    <script>
        function confirmUpdate(){
            return confirm("Are you sure for update ?");
        }
    </script>
</body>

</html>