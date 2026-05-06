<?php
include '../connect.php';

$discussion_id = mysql_real_escape_string($_REQUEST['discussion_id']);
$discussion = mysql_real_escape_string($_REQUEST['discussion']);
$from_name = mysql_real_escape_string($_REQUEST['from_name']);
$to_name = mysql_real_escape_string($_REQUEST['to_name']);
$to_email = mysql_real_escape_string($_REQUEST['to_email']);


//$invite_code = mysql_real_escape_string($_REQUEST['promo_code']);






// Get the list of people invited

$from = "from: ".$from_name."@problemio.com";  // From: webmaster@example.com'
		$to_email_address = $to_email;
		$subject = 'Brainstorm a business discussion with me';
		$contents = 'Hi '.$to_name.',

Your friend '.$from_name.' has invited you to to help answer their business discussion posted on our app. Here is the discussion:

'.$discussion.'

To participate, visit this url to download the Android app:
https://play.google.com/store/apps/details?id=com.problemio

Once you open the app, click on community, and click the button to browse through discussions until you see this discussion from your friend.
After that, you will be able to discuss this issue with your friend and other members of our community, right on the app.


Good luck from the Problemio apps team. ';

mail($to_email_address, $subject, $contents, $from);



?>

