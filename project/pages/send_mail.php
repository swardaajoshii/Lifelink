<?php
include("../config/db.php");

$request_id = $request_id; // save_request.php मधून येईल

$yes_link = "http://localhost/project/pages/response.php?id=$request_id&action=yes";
$no_link = "http://localhost/project/pages/response.php?id=$request_id&action=no";

// Simple mail (demo साठी)
$to = "test@gmail.com"; // donor / blood bank email
$subject = "Blood Request";

$message = "
Blood Request Available

Click below:

YES: $yes_link
NO: $no_link
";

$headers = "From: your_email@gmail.com";

mail($to, $subject, $message, $headers);
?>
