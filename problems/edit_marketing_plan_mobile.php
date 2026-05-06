<?php
include '../connect.php';

$business = mysql_real_escape_string($_REQUEST["business_name"]);
$business_id = mysql_real_escape_string($_REQUEST["business_id"]);
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$name = mysql_real_escape_string($_REQUEST["person_name"]);
$email = mysql_real_escape_string($_REQUEST['person_email']);
$privacy = mysql_real_escape_string($_REQUEST['privacy']);

if ( empty($privacy) || !isset ( $privacy ) )
{
	$privacy = "0";
}

// Validate the call
if ( empty ( $business ) || !isset ( $business ) )
{
	//error_log ( ".......error validating the business in edit_business_mobile.php - no business");

	$error = "no_business_name";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating the solution in edit_business_mobile.php - no member id");

	$error = "not_logged_in";
	echo $error;
}
else
if ( empty ( $business_id ) || !isset ( $business_id ) )
{
	//error_log ( ".......error validating the business in edit_business_mobile.php - no business id");

	$error = "no_business_id";
	echo $error;
}
else
{
	// First get this problem from the database as it is
	$get_problem = "select marketing_plan_id , member_id , name from marketing_plans where marketing_plan_id = ".$business_id." and member_id = ".$member_id;

	$result = mysql_query ( $get_problem );

	if(!$result)
	{
		// Send me an email with the error:
		//$from = "from: edit_marketing_plan_mobile_error@comehike.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error when getting a marketing plan to edit';
		//$contents = 'Error in edit_marketing_plan_mobil.php - here is the sql: '.$get_problem.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);

        $error = "get_business_error";
        echo $error;
	}
	else
	{
		// Now scroll through the result set and get the problem data.
        if (mysql_num_rows($result) > 0 )
        {
        	// Update the problem here
            $update_problem = 'update marketing_plans set name = "'.$business.'" , privacy = '.$privacy.' where marketing_plan_id = '.$business_id;

            $update_result = mysql_query ( $update_problem );

            if(!$update_result)
            {
                // Send me an email with the error:
                //$from = "from: edit_marketing_plan_mobile_error@comehike.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when editing a marketing plan';
                //$contents = 'Error in edit_marketing_plan_mobile.php - here is the sql: '.$update_problem.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
            }
            else
            {
               $error = "success";
               echo $error;
            }
        }
        else
        {
        	// Let me know that there is no such business.
        	$error = "no_business";
        	echo $error;
        }
	}


}
?>
