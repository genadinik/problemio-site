<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$business_id = mysql_real_escape_string($_REQUEST['business_id']);

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating the member in delete_business_mobile.php - no member id");
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $business_id ) || !isset ( $business_id ) )
{
	//error_log ( ".......error validating the business id in add_question_mobile.php - no business id");

	$error = "no_business_id";
	echo $error;
}
else
{
	// Once all is validated, see if there is such a problem that is with this user.  If so, delete it.
	$get_business = "select problem_id from problems where problem_id = ".$business_id." and creator_member_id = ".$member_id;

	$result = mysql_query ( $get_business );

	if(!$result)
	{
			// Send me an email with the error:
             //$from = "from: delete_business_mobile_error@problemio.com";  // From: webmaster@example.com
             //$to_email_address = 'alex.genadinik@gmail.com';
             //$error_subject = 'Error when getting business';
             //$contents = 'Error in delete_business_mobile.php - here is the sql: '.$get_business.' and here is the error: '.mysql_error();

             //mail($to_email_address, $error_subject, $contents, $from);

             // Make an error message
             $error = "error_getting_business";
             echo $error;
	}
	else
	{
		if (mysql_num_rows($result) > 0 )
		{
			$delete_business = "delete from problems where problem_id = ".$business_id;

            $delete_result = mysql_query ( $delete_business );

            if(!$delete_result)
            {
                     //Send me an email with the error:
                     //$from = "from: delete_business_mobile_error@problemio.com";  // From: webmaster@example.com
                     //$to_email_address = 'alex.genadinik@gmail.com';
                     //$error_subject = 'Error when deleting the business';
                     //$contents = 'Error in delete_business_mobile.php - here is the sql: '.$delete_business.' and here is the error: '.mysql_error();

                     //mail($to_email_address, $error_subject, $contents, $from);

                     // Make an error message
                     $error = "error_deleting_business";
                     echo $error;
            }
            else
            {
                     $error = "success";
                     echo $error;
            }
		}
		else
		{
			// Send me an email with the error:
             //$from = "from: delete_business_mobile_error@problemio.com";  // From: webmaster@example.com
             //$to_email_address = 'alex.genadinik@gmail.com';
             //$error_subject = 'Error when getting business - nothing found.';
             //$contents = 'Error in delete_business_mobile.php - here is the sql: '.$get_business.' and here is the error: '.mysql_error();

             //mail($to_email_address, $error_subject, $contents, $from);

             // Make an error message
             $error = "business_not_found";
             echo $error;
		}
	}
}
?>
