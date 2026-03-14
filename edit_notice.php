<?php
session_start();
require "database_connect/db_connect.php";

if(!isset($_SESSION['teacher_id'])){
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$id = intval($_GET['id']);

// Fetch notice
$stmt = mysqli_prepare($conn,
 "SELECT * FROM notices WHERE id=? AND teacher_id=?");
mysqli_stmt_bind_param($stmt,"is",$id,$teacher_id);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
$notice=mysqli_fetch_assoc($result);

if(!$notice){
    echo "Notice not found!";
    exit();
}

// Update
if(isset($_POST['update'])){
    $title=trim($_POST['title']);
    $desc=trim($_POST['description']);

    $stmt=mysqli_prepare($conn,
     "UPDATE notices SET title=?, description=? WHERE id=? AND teacher_id=?");
    mysqli_stmt_bind_param($stmt,"ssii",$title,$desc,$id,$teacher_id);
    mysqli_stmt_execute($stmt);

    header("Location: view_notice.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Notice</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px}
.form-box{
 max-width:500px;
 margin:auto;
 background:#fff;
 padding:25px;
 border-radius:10px;
 box-shadow:0 5px 15px rgba(0,0,0,.2);
}
input,textarea{
 width:100%;
 padding:10px;
 margin-bottom:15px;
}
button{
 background:#4caf50;
 color:#fff;
 border:none;
 padding:10px;
 width:100%;
 cursor:pointer;
}
</style>
</head>

<body>
<div class="form-box">
<h2>Edit Notice</h2>

<form method="POST">
<input type="text" name="title" value="<?= htmlspecialchars($notice['title']) ?>" required>
<textarea name="description" rows="5" required><?= htmlspecialchars($notice['description']) ?></textarea>
<button name="update">Update Notice</button>
</form>

</div>
</body>
</html>
