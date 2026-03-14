<?php
require "database_connect/db_connect.php";

if (!isset($_GET['token'])) {
    die("Invalid request");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);

$check = mysqli_query($conn,
    "SELECT id FROM users 
     WHERE reset_token='$token' 
     AND token_expire > NOW()"
);

if (mysqli_num_rows($check) == 0) {
    die("Link invalid or expired");
}

if (isset($_POST['reset'])) {

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
        "UPDATE users 
         SET password='$password',
             reset_token=NULL,
             token_expire=NULL
         WHERE reset_token='$token'"
    );

    echo "Password reset successful!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h2>Reset Password</h2>

<form method="post">
    <input type="password" name="password" placeholder="New password" required>
    <br><br>
    <button name="reset">Reset Password</button>
</form>

</body>
</html>
