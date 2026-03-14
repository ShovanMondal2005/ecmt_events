<?php
session_start();

require "database_connect/db_connect.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = trim($_SESSION['student_id']);
$event_id   = intval($_GET['id']);

// 1️⃣ Check: already registered or not
$check_sql = "SELECT student_id FROM event_registration 
              WHERE event_id = ? AND student_id = ?";

$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, "is", $event_id,$student_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    // Already registered
    mysqli_stmt_close($stmt);
    header("Location: view&register.php?msg=already_registered");
    exit;
}

mysqli_stmt_close($stmt);

$test = mysqli_query($conn, "SELECT id FROM users WHERE id='$student_id'");

if(mysqli_num_rows($test) == 0){
    die("Student ID not found in users table: " . $student_id);
}

// 2️⃣ If not registered → insert
$insert_sql = "INSERT INTO event_registration (event_id, student_id)
               VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $insert_sql);
mysqli_stmt_bind_param($stmt, "is", $event_id, $student_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

// 3️⃣ Redirect after success
header("Location: view&register.php?msg=success");
exit;
?>
