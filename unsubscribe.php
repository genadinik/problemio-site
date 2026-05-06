<?php
include 'connect.php';

$email = mysql_real_escape_string($_REQUEST["email"]);

if ( empty ( $email ) || !isset ( $email ) )
{
	echo '<p>Error occured. Please let us know about this.</p>';
}
else
{
	$select_if_person_exists = 'select user_id from users where email = "'.$email.'"';

	$check_result = mysql_query ( $select_if_person_exists );
	if(!$check_result)
	{
		$from = "from: reminder_unsubscribe_error@problemio.com";  // From: webmaster@example.com
		$to_email_address = 'alex.genadinik@gmail.com';
		$error_subject = 'Error getting user by email';
		$contents = 'Error in unsubscribe.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

		mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
		error_log ( ".......0 ");
       // Check if there is more than 0 matches for this email.
       if (mysql_num_rows($check_result) > 0 )
       {
            // That means the email is already in the database. So just check if the current user id
            // is same as the user_id that is already being used by this email.

            // If its same, everything is ok, if it is not same, email me.
            while($row = mysql_fetch_assoc($check_result))
            {
                 //$existing_email  = $row['email'];
                 //$existing_first_name  = $row['first_name'];
                 $existing_user_id  = $row['user_id'];
            }
       }

       // NOW UPDATE REMINDER TABLE AND SET THAT USER_IF TO 4
       $update_unsubscribe = "update user_reminders set schedule = 4 where user_id = ".$existing_user_id;

       $u_result = mysql_query ( $update_unsubscribe );

	   if(!$u_result)
	   {
			$from = "from: reminder_unsubscribe_error@problemio.com";  // From: webmaster@example.com
			$to_email_address = 'alex.genadinik@gmail.com';
			$error_subject = 'Error getting user by email';
			$contents = 'Error in unsubscribe.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

			mail($to_email_address, $error_subject, $contents, $from);
	   }
	   else
	   {
			echo '<p>Unsubscribed successfully!</p>';
			echo '<p>Remember, you can always email the app developer and suggest what could have made the app better for you:</p>';
			echo '<p><a href="mailto:alex@problemio.com?Subject=Unsubscribe%20feedback">Email Developer</a></p>';
	   }
	}
}

?>