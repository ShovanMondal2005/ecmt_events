<?php
require "database_connect/db_connect.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM create_event WHERE e_id=$id");

header("Location: fetch_events.php");
?>
