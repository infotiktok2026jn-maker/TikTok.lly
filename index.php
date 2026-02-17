<?php
// ---------------------------
// BULK EMAIL SENDER (TikTok)
// ---------------------------

// Include PHPMailer (make sure PHPMailer files exist in same folder)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $emails = explode(",", $_POST["emails"]);
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    foreach ($emails as $email) {

        $mail = new PHPMailer(true);

        try {
            // ---------------- SMTP SETTINGS ----------------
            // PUT YOUR SMTP DETAILS HERE
            $mail->isSMTP();
            $mail->Host = "YOUR_SMTP_HOST";
            $mail->SMTPAuth = true;
            $mail->Username = "YOUR_SMTP_USERNAME";
            $mail->Password = "YOUR_SMTP_PASSWORD";
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;
            // ------------------------------------------------

            $mail->setFrom("no-reply@tiktok.com", "TikTok");
            $mail->addAddress(trim($email));

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            $status = "Emails sent successfully!";
        } catch (Exception $e) {
            $status = "Error sending email.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>TikTok Bulk Mail Sender</title>

<style>
body{
    background:#f4f4f4;
    font-family:Arial;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#000;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:6px;
    border:1px solid #ddd;
}

button{
    width:100%;
    padding:12px;
    background:#ff2c55;
    color:white;
    border:none;
    border-radius:6px;
    margin-top:15px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#e0264a;
}

.status{
    text-align:center;
    color:green;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="container">
<h2>TikTok Bulk Email Sender</h2>

<div class="status"><?php echo $status; ?></div>

<form method="POST">

<label>Recipient Emails (comma separated)</label>
<textarea name="emails" placeholder="example1@gmail.com, example2@gmail.com"></textarea>

<label>Subject</label>
<input type="text" name="subject" placeholder="Email subject">

<label>Message</label>
<textarea name="message" rows="6" placeholder="Your message"></textarea>

<button type="submit">Send Emails</button>

</form>
</div>

</body>
</html>
