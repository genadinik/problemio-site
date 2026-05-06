<?php
include '../connect.php';

$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);
$from_name = mysql_real_escape_string($_REQUEST['from_name']);
$to_name = mysql_real_escape_string($_REQUEST['to_name']);

//$from_email = mysql_real_escape_string($_REQUEST['from_email']);
$to_email = mysql_real_escape_string($_REQUEST['to_email']);
$invite_code = mysql_real_escape_string($_REQUEST['promo_code']);
$inviter_id = mysql_real_escape_string($_REQUEST['inviter_id']);


	//	        String query = String.format("problem_id=%s&from_name=%s&to_name=%s&to_emails=%s&promo_code=%s",




// Get the list of people invited

$from = "from: ".$from_name."@problemio.com";  // From: webmaster@example.com'
		$to_email_address = $to_email;
		$subject = 'Brainstorm a business with me';
		$contents = 'Hi '.$to_name.',

Your friend '.$from_name.' has invited you to plan a business that they are currently planning.

Here is how to participate.

Url to the Android app:
https://play.google.com/store/apps/details?id=business.premium

Url to the iPhone or iPad app:
https://itunes.apple.com/us/app/business-plan-and-coach/id554845193

Once you open the app, click on my-businesses, and click the button to enter the invite code.

Enter this invite code: '.$invite_code.'

After that, you will be able to plan the business with your friend, right on the app.

Good luck from the Problemio apps team. ';

mail($to_email_address, $subject, $contents, $from);



?>

