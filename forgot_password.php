<?php
require "database_connect/db_connect.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "PHPMailer/PHPMailer.php";
require "PHPMailer/SMTP.php";
require "PHPMailer/Exception.php";

$msg = "";

if (isset($_POST['submit'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Email exists কিনা check
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {

        // Token generate
        $token  = bin2hex(random_bytes(32));
        $expire = date("Y-m-d H:i:s", strtotime("+15 minutes"));

        mysqli_query($conn,
            "UPDATE users 
             SET reset_token='$token', token_expire='$expire' 
             WHERE email='$email'"
        );

        $link = "http://localhost/ECMT_EVENTS/reset_password.php?token=$token";

        // ---------- EMAIL SEND ----------
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.ecmt.in';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'yourgmail@ecmt.in';       // 👉 তোমার Gmail
            $mail->Password   = 'YOUR_APP_PASSWORD';         // 👉 App password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('yourgmail@ecmt.in', 'ECMT Events');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = "
                <p>You requested a password reset.</p>
                <p>Click the link below to reset your password:</p>
                <p><a href='$link'>$link</a></p>
                <p>This link will expire in 15 minutes.</p>
            ";

            $mail->send();
        } catch (Exception $e) {
            // silent fail (security reason)
        }
    }

    // SAME MESSAGE FOR ALL (security)
    $msg = "If the email exists, a reset link has been sent.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>

<h2>Forgot Password</h2>

<form method="post">
    <input type="email" name="email" placeholder="Enter registered email" required>
    <br><br>
    <button name="submit">Send Reset Link</button>
</form>

<p><?php echo $msg; ?></p>

</body>
</html>
