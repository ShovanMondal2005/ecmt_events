<?php
require "database_connect/db_connect.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM event_types WHERE type_id=$id");

header("Location: create_event_type.php");
?>
