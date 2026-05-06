<?php
include("/home/webadmin/problemio.com/html/connect.php");

// This script will run daily to see if there are any reminders needed to send to people.

// Email me that this happened just as a sanity check.  When this does not email me I will know something went wrong.
$from = "from: crontab_success@problemio.com";  // From: webmaster@example.com'
$to_email_address = 'alex.genadinik@gmail.com';
$subject = 'Crontab just ran!';
$contents = 'There is really no message.  The only thing is that there is good news that the crontab program ran';

mail($to_email_address, $subject, $contents, $from);




	$timestamp = time();
	if(date('j', $timestamp) === '1')
	{
		// Make query for where people schedule = 1, 2, 3
		//echo "It is the first day of the month today\n";

		$select_reminders = 'select user_reminders.user_id , device_id , first_name, email , schedule from user_reminders left join users on user_reminders.user_id = users.user_id where schedule < 4';

	}
	else
	if(date('D', $timestamp) === 'Mon')
	{
		// Make query for where people schedule = 1 and 2
		//echo "It is Thursday today\n";

				$select_reminders = 'select user_reminders.user_id , device_id , first_name, email , schedule from user_reminders left join users on user_reminders.user_id = users.user_id where schedule < 3';
	}
	else
	{
			$select_reminders = 'select user_reminders.user_id , device_id , first_name, email , schedule from user_reminders left join users on user_reminders.user_id = users.user_id where schedule < 2';
		// Make query only for where people schedule = 1
	}


//echo "Query: ".$select_reminders ;


// Now I should check if there was a hike which happened yesterday.
//$select_reminders = 'select user_reminders.user_id , device_id , first_name, email , schedule from user_reminders left join users on user_reminders.user_id = users.user_id';

$result = mysql_query ( $select_reminders );

if(!$result)
{
   // Email me the error
   $from = "from: get_reminders_error@comehike.com";  // From: webmaster@example.com'
   $to_email_address = 'alex.genadinik@gmail.com';
   $subject = 'Error getting reminders to send';
   $contents = 'Hi, in create_reminders.php, while getting reminders, did this sql: '.$select_reminders.' and got this is the error: '.mysql_error();

   mail($to_email_address, $subject, $contents, $from);
}
else
{

	if(mysql_num_rows($result) > 0 )
	{
		// Scroll through the result set
		while($row = mysql_fetch_assoc($result))
		{

			$device_id = $row['device_id'];
			$first_name  = $row['first_name'];
			$schedule  = $row['schedule'];
			$email  = $row['email'];

			// CREATE A REMINDER
			//echo '<p>Reminder schedule: '.$schedule.'</p>';
			if ( $schedule == "1" )
				$when =  "daily";
			if ( $schedule == "2" )
				$when = "weekly";
			if ( $schedule == "3" )
				$when = "monthly";
			//if ( $schedule == "4" )
			//	$when = "Never";
			//echo '<hr />';

			// SEND AN EMAIL
            if ( isset ($email) && !empty($email))
            {
				$from = "from: BusinessPlanApp@problemio.com";  // From: webmaster@example.com'
                $to_email_address = $email;
                //$to_email_address = 'alex.genadinik@gmail.com';
                $subject = 'Your '.$when.' reminder to keep making business progress';
                $contents = 'Hi '.$first_name.',

This is your reminder to keep you motivated, and keep making progress with your business.
Check your to-do list for things you might have already done to get closer to your goal, or add things you need to do. Try to make some progress every day or week.

Remember, if you are facing challenges, you can get advice on the app or invite friends to collaborate in planning your business with you.



To Unsubscribe from these emails, please visit:
http://www.problemio.com/unsubscribe.php?email='.$email.'

or log into the app to change the frequency of reminder emails.';


					mail( $to_email_address, $subject, $contents, $from);
			}


			// CREATE A PUSH NOTIFICATION
			if ( !empty ( $device_id ) && isset ( $device_id ) )
			{
				// NOW SEND PUSH NOTIFICATION!!!
				// Set POST variables
				$url = 'https://android.googleapis.com/gcm/send';

								//$message=array("Someone commented on your business." );
				$device_ids = array( $device_id );

				$headers = array(
						'Authorization: key=' . 'AIzaSyDQ2O8VYa_Ibr_EhE3XGMqB7YIzcyNlOnY',
						'Content-Type: application/json'
				);

				$t_data = array();
				$t_data['message'] = 'Your '.$when.' reminder to make progress on your business';

				$t_json = array( 'registration_ids' => $device_ids , 'data' => $t_data );

				// Open connection
				$ch = curl_init();

				curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Authorization: key=AIzaSyDQ2O8VYa_Ibr_EhE3XGMqB7YIzcyNlOnY', 'Content-Type: application/json' ) );
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode( $t_json ) );

				curl_setopt($ch, CURLOPT_URL, $url);

				// Execute post
				$result = curl_exec($ch);

									//error_log ( ".......question RESULT: ".$result);


				if ($result === FALSE)
				{
					//die('Curl failed: ' . curl_error($ch));
				}

				// Close connection
				curl_close($ch);
			}
		}
	}
	else
	{
		// In case no reminders found.  Just email me and say this thing ran.
		$from = "from: crontab_ran@comehike.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'No Reminders!';
		$contents = 'Hi, in problemio.com - create_reminders.php, no reminders found.';

	    mail($to_email_address, $subject, $contents, $from);
	}
}










// ------------------------------------------------------------------------------------------------------------------------

function yes ( $first_name , $hike_id , $email)
{
	echo '<p>email: '.$email.'</p>';

	$from = "from: Yesterdays Hike@comehike.com";
	$to_email_address = 'alex.genadinik@gmail.com';
	$subject = 'Did You Enjoy the Hike Yesterday?';
	$contents = 'Hi '.$first_name.',

You RSVP\'d YES for the hike.  If you attended, there are some fun things you can do in the review section:

- Tell us what kind of nature you saw and contribute to our community-made wildlife map
- Give other hikers prizes or badges if you enjoyed meeting them, or they were a great addition to the group
- Rate the hike and give suggestions for improvements
- Post your photos of the hike!

Here is the post-hike page:
http://www.comehike.com/hikes/hike_review.php?hike_id='.$hike_id.'&guid='.$guid;

	mail($to_email_address, $subject, $contents, $from);
}

function maybe ( $first_name , $hike_id , $email )
{
	$from = "from: Yesterdays Hike@comehike.com";
	$to_email_address = 'alex.genadinik@gmail.com';
	$subject = 'Did You Enjoy the Hike Yesterday?';
	$contents = 'Hi '.$first_name.',

You RSVP\'d Maybe for the hike.  If you attended, there are some fun things you can do in the review section:

- Tell us what kind of nature you saw and contribute to our community-made wildlife map
- Give other hikers prizes or badges if you enjoyed meeting them, or they were a great addition to the group
- Rate the hike and give suggestions for improvements
- Post your photos of the hike!

Here is the post-hike page:
http://www.comehike.com/hikes/hike_review.php?hike_id='.$hike_id.'&guid='.$guid;

	mail($to_email_address, $subject, $contents, $from);
}
?>