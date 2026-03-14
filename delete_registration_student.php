<?php
session_start();
require "database_connect/db_connect.php";

/*
  Optional (recommended):
  here can check teacher login  
  if (!isset($_SESSION['teacher_id'])) {
      header("Location: teacher_login.php");
      exit;
  }
*/

if (isset($_GET['event_id']) && isset($_GET['student_id'])) {

    $event_id   = intval($_GET['event_id']);
    $student_id = intval($_GET['student_id']);

    // Delete only from registration table
    $sql = "DELETE FROM event_registration 
            WHERE event_id = ? AND student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $event_id, $student_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

}

// it will back before delete page
header("Location: viewRegisterStudents.php");
exit;
