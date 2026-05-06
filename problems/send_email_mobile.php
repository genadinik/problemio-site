<?php
include '../connect.php';

// Now do the add-problem stuff
$subject = mysql_real_escape_string($_REQUEST['subject']);
$body = mysql_real_escape_string($_REQUEST['body']);


		// Send me an email with the error:
		$from = "from: mobile_emails@problemio.com";  // From: webmaster@example.com
		$to_email_address = 'alex.genadinik@gmail.com';
		$error_subject = $subject;
		$contents = $body;

		mail($to_email_address, $error_subject, $contents, $from);
		
		// Make a message
        echo "ok";		
?>
