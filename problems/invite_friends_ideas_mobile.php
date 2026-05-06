<?php
include '../connect.php';

$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);
$from_name = mysql_real_escape_string($_REQUEST['from_name']);
$to_name = mysql_real_escape_string($_REQUEST['to_name']);

//$from_email = mysql_real_escape_string($_REQUEST['from_email']);
$to_email = mysql_real_escape_string($_REQUEST['to_email']);
$invite_code = mysql_real_escape_string($_REQUEST['promo_code']);
$inviter_id = mysql_real_escape_string($_REQUEST['inviter_id']);


//	error_log ( ".......business id:".$problem_id."*");


if ( !empty ( $problem_id ) && isset ( $problem_id ) )
{
	$select_invite_code = "select invite_code from problems where problem_id = ".$problem_id;

	$result = mysql_query($select_invite_code);

	if(!$result)
	{
		// Email me the error
		$from = "from: enter_invite_code_idas_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting ideas invite code';
		$contents = 'Hi, in enter_invite_code_ideas.php, while getting invite code for business, did this sql: '.$select_invite_code.' and got this error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
		    while($row = mysql_fetch_assoc($result))
		    {
		        $invite_code = $row['invite_code'];
		    }
		}
	}









// Get the list of people invited

$from = "from: ".$from_name."@problemio.com";  // From: webmaster@example.com'
		$to_email_address = $to_email;
		$subject = 'Brainstorm a business with me';
		$contents = 'Hi '.$to_name.',

Your friend '.$from_name.' has invited you to plan a business that they are currently planning.

Here is how to participate.  Download the mobile app:
https://play.google.com/store/apps/details?id=com.businessideas

and here is the link for iOS:
https://itunes.apple.com/us/app/small-business-ideas-help/id583498069?ls=1&mt=8

Once you open the app, click on plan my ideas, and click the button to enter the invite code.

Enter this invite code: '.$invite_code.'

After that, you will be able to plan the business with your friend, right on the app.

And good luck from the Problemio.com team ';

mail($to_email_address, $subject, $contents, $from);


}
?>

