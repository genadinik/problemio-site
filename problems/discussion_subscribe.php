<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$name = mysql_real_escape_string($_REQUEST['name']);
$email = mysql_real_escape_string($_REQUEST['email']);

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $email ) || !isset ( $email ) )
{
	$error = "no_email";
	echo $error;
}
else
if ( empty ( $name ) || !isset ( $name ) )
{
	$error = "no_name";
	echo $error;
}
else
{
	// CHECK IF MEMBER HAS USER_ID SET WITH NAME/EMAIL. IF NOT UPDATE THEM.
	$select_if_person_exists = 'select first_name , email from users where user_id = '.$member_id;

	$check_result = mysql_query ( $select_if_person_exists );
	if(!$check_result)
	{
		//$from = "from: add_discussion_subscribe_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error getting user by user_id';
		//$contents = 'Error in add_discussion_subscribe_mobile.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
       // Check if there is more than 0 matches for this email.
       if (mysql_num_rows($check_result) > 0 )
       {
            // If its same, everything is ok, if it is not same, email me.
            while($row = mysql_fetch_assoc($check_result))
            {
                 $existing_email  = $row['email'];
                 $existing_first_name  = $row['first_name'];
                 $existing_user_id  = $row['user_id'];
            }
       }
	}

	// IF NO EMAIL , NAME - update.
	if ( empty ( $existing_email ) || !isset ( $existing_email ) )
	{
		$update_user = 'update users set email = "'.$email.'" , first_name = "'.$name.'" where user_id = '.$member_id;

		$update_result = mysql_query ( $update_user );

		if(!$update_result)
		{
			// EMAIL ME THERE WAS AN ERROR
			//$from = "from: add_discussion_subscribe_mobile_error@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error updating user information';
			//$contents = 'Error in add_discussion_subscribe_mobile.php - here is the sql: '.$update_user.' and here is the error: '.mysql_error();

			//mail($to_email_address, $error_subject, $contents, $from);
		}
	}

	// All validated ok, now add to db.
	$sql = "insert into discussion_subscriptions ( member_id , date  ) values
	( ".$member_id." , NOW() ) ";

	$result = mysql_query ( $sql );

	if(!$result)
	{
		$error_message = mysql_error( );
		$pos = strpos ( $error_message ,  'Duplicate entry' );

		if($pos != false)
		{
			// Send me an email with the error:
			//$from = "from: add_discssion_subscription_error@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error adding discussion subscription';
			//$contents = 'Error in add_discussion_subscription_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

			//mail($to_email_address, $error_subject, $contents, $from);

			// Make an error message
			$error = "error_adding_subscription";
			echo $error;
		}
		else
		{
			echo "duplicate";
		}

	}
	else
	{
		echo "200";
	}
}
?>

