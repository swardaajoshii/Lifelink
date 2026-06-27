<?php
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];

/* USER */
$user = pg_fetch_assoc(pg_query_params($conn,
"SELECT * FROM users WHERE user_id=$1",
array($user_id)));

/* REQUEST */
$req = pg_fetch_assoc(pg_query_params($conn,
"SELECT * FROM recipient 
WHERE user_id=$1 
ORDER BY request_id DESC 
LIMIT 1",
array($user_id)));

$subject = "🚨 LifeLink Emergency Help Request";

/* ✅ HTML MESSAGE */
$message = "
<h3>🚨 Someone needs urgent help!</h3>

<p><b>👤 Name:</b> {$user['name']}</p>
<p><b>🩸 Blood:</b> {$req['needed_blood_group']}</p>
<p><b>📍 Location:</b> {$req['current_location']}</p>

<br>

<a href='http://localhost/project/pages/response.php?status=yes&uid={$user_id}' 
style='padding:10px 20px;background:green;color:white;text-decoration:none;border-radius:5px;'>
YES 👍
</a>

<br><br>

<a href='http://localhost/project/pages/response.php?status=no&uid={$user_id}' 
style='padding:10px 20px;background:red;color:white;text-decoration:none;border-radius:5px;'>
NO ❌
</a>
";

function sendMail($to, $subject, $message){

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'awatevaishanavi@gmail.com';
        $mail->Password = 'wlfxutgamdpygkqx';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('awatevaishanavi@gmail.com', 'LifeLink');
        $mail->addAddress($to);

        /* ✅ IMPORTANT */
        $mail->isHTML(true);

        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();

    } catch (Exception $e) {
        echo $mail->ErrorInfo;
    }
}

/* TEST */
sendMail("awatevaishanavi@gmail.com", $subject, $message);

echo "<script>
alert('📩 Request sent successfully!');
window.location='profile.php';
</script>";
?>
