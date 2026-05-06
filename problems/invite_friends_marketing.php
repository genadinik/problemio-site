<?php
include '../connect.php';

$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);
$from_name = mysql_real_escape_string($_REQUEST['from_name']);
$to_name = mysql_real_escape_string($_REQUEST['to_name']);

$to_email = mysql_real_escape_string($_REQUEST['to_email']);
$invite_code = mysql_real_escape_string($_REQUEST['promo_code']);
$inviter_id = mysql_real_escape_string($_REQUEST['inviter_id']);


//	error_log ( ".......business id:".$problem_id."*");


if ( !empty ( $problem_id ) && isset ( $problem_id ) )
{
	$select_invite_code = "select invite_code from marketing_plans where marketing_plan_id = ".$problem_id;

	$result = mysql_query($select_invite_code);

	if(!$result)
	{
		// Email me the error
		$from = "from: enter_invite_code_marketing_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting marketing invite code';
		$contents = 'Hi, in enter_invite_code_marketing.php, while getting invite code for business, did this sql: '.$select_invite_code.' and got this error: '.mysql_error();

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
		$subject = 'Brainstorm a marketing plan with me';
		$contents = 'Hi '.$to_name.',

Your friend '.$from_name.' has invited you to plan marketing for a business they are working on.

Here is how to participate.  Download the Android app:
https://play.google.com/store/apps/details?id=com.marketingpremium

Or our iOS app:
https://itunes.apple.com/us/app/marketing-advertising-articles/id587238156?ls=1&mt=8

Once you open the app, click on plan my marketing, and click the button to enter the invite code.

Enter this invite code: '.$invite_code.'

After that, you will be able to plan the marketing campaign with your friend, right on the app.

And good luck from the Problemio.com team ';

mail($to_email_address, $subject, $contents, $from);


}
?>

