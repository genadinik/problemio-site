<?php
include '../connect.php';
include '../global.php';

// Get member_id from session
$member_id = $_SESSION['user_id'];

$problem_id = mysql_real_escape_string($_POST["problem_id"]);
$message = mysql_real_escape_string($_POST["message"]);
$problem_title = mysql_real_escape_string($_POST["problem_title"]);

if ( $member_id != 1 && $member_id != 34 && $member_id != 21 && $member_id != 7 && $member_id != 42 )
{
    $from = "from: prob_alert@problemio.com";  // From: webmaster@example.com
    $to_email_address = 'alex.genadinik@gmail.com';
    $error_subject = message;
    $contents = 'Member id was: '.$member_id.' and problem_id was: '.$problem_id.' and problem_title: '.$problem_title.' 

    and here is the message:
    '.$message;

    mail($to_email_address, $error_subject, $contents, $from);
}		
?>
