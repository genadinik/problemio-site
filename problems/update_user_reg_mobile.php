<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$reg_id = mysql_real_escape_string($_REQUEST['reg_id']);

if ( empty ( $member_id ) || !isset ( $member_id ) )
{
//	error_log ( ".......error validating the member_id in update_user_reg_mobile.php - no member id");
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $reg_id ) || !isset ( $reg_id ) )
{
//	error_log ( ".......error validating the reg id in update_user_reg_mobile.php - no name");
	$error = "no_name";
	echo $error;
}
else
{
	// Now query for the user with this id:
	$select_user = "update users set device_id = '".$reg_id."' where user_id = ".$member_id;

	$result = mysql_query ( $select_user );

	if(!$result)
	{
             // Send me an email with the error:
             //$from = "from: update_user_reg_mobile_error@problemio.com";  // From: webmaster@example.com
             //$to_email_address = 'alex.genadinik@gmail.com';
             //$error_subject = 'Error when updating user';
             //$contents = 'Error in update_user_reg_mobile.php - here is the sql: '.$select_user.' and here is the error: '.mysql_error();

             //mail($to_email_address, $error_subject, $contents, $from);

             // Make an error message
             $error = "error_updating_user_reg";
             echo $error;
	}
	else
	{
		echo "200";
	}
}











?>
