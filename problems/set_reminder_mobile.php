<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$schedule = mysql_real_escape_string($_REQUEST['schedule']);
$email = $_REQUEST['email'];
$platform = $_REQUEST['platform'];

$successfully_added = "0";

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating the member id in set_reminder_mobile.php - no member id");
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $schedule ) || !isset ( $schedule ) )
{
	//error_log ( ".......error validating the schedule in set_reminder_mobile.php - no schedule");

	$error = "no_comment";
	echo $error;
}
else
{
	// FIRST GET THE USER FROM THE DB.
	$get_reminder = "select reminder_id from user_reminders where user_id = ".$member_id;

	$result = mysql_query ( $get_reminder );

	if(!$result)
	{
            // Send me an email with the error:
            //$from = "from: set_reminder_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting reminder';
            //$contents = 'Error in set_reminder_mobile.php - here is the sql: '.$get_reminder.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            $error = "error_getting_reminder";
            echo $error;
	}
	else
	{
            // Return JSON here :)
            if (mysql_num_rows($result) > 0 )
            {
                     // UPDATE
					 $up_sql = "update user_reminders set schedule = '".$schedule."' where user_id = ".$member_id;

					 $up_result = mysql_query ( $up_sql );

					if(!$up_result)
					{
							// Send me an email with the error:
							//$from = "from: update_reminder_mobile_error@problemio.com";  // From: webmaster@example.com
							//$to_email_address = 'alex.genadinik@gmail.com';
							//$error_subject = 'Error updating reminder';
							//$contents = 'Error in set_reminder_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

							//mail($to_email_address, $error_subject, $contents, $from);

							$error = "error_updating_reminder";
							echo $error;
					}
					else
					{
					    $successfully_added = "1";
					}
            }
            else
            {
                 // INSERT
                 $sql = "insert into user_reminders ( user_id , schedule ) values ( ".$member_id." ,'".$schedule."'  ) ";

				 $insert_result = mysql_query ( $sql );

				if(!$insert_result)
				{
						// Send me an email with the error:
						//$from = "from: set_reminder_mobile_error@problemio.com";  // From: webmaster@example.com
						//$to_email_address = 'alex.genadinik@gmail.com';
						//$error_subject = 'Error setting reminder';
						//$contents = 'Error in set_reminder_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

						//mail($to_email_address, $error_subject, $contents, $from);

						$error = "error_setting_reminder";
						echo $error;
				}
				else
				{
				   $successfully_added = "1";
				}
            }

            // CHECK IF ADDED, THEN UPDATE EMAIL.
            if ( $successfully_added == "1" && $platform == "ios_ideas" && !empty ( $email ) && isset ( $member_id ))
            {
            	$update_email = "update users set email = '".$email."' where user_id = ".$member_id;

				 $email_update_result = mysql_query ( $update_email );

				 if(!$email_update_result)
				 {
						// Send me an email with the error:
						//$from = "from: set_reminder_mobile_error@problemio.com";  // From: webmaster@example.com
						//$to_email_address = 'alex.genadinik@gmail.com';
						//$error_subject = 'Error setting email for reminder';
						//$contents = 'Error in set_reminder_mobile.php - here is the sql: '.$update_email.' and here is the error: '.mysql_error();

						//mail($to_email_address, $error_subject, $contents, $from);

						$error = "error_updating_email";
						echo $error;
				 }
				 else
				 {
				        //$successfully_added = "1";
				        echo "success";
				 }



            }
            else
            {
               // MAYBE SET ME EMAIL?
            }
	}
}



?>
