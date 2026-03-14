<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "ecmt_events";

$conn = new mysqli($servername,$username,$password,$database);
if($conn->connect_error){
    die("Database Error is : ".$conn->connect_error);
}
?>