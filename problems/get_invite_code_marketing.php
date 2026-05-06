<?php
include '../connect.php';

// Now do the add-problem stuff
$business_id = mysql_real_escape_string($_REQUEST['business_id']);

if ( empty ( $business_id ) || !isset ( $business_id ) )
{
	//error_log ( ".......error validating the business id in get_invite_code_movile.php - no business_id");
	$error = "no_business_id";
	echo $error;
}
else
{
	// FIRST CHECK IF THERE IS ALREADY AN INVITE CODE
	$check_if_code_exists = "select invite_code from marketing_plans where marketing_plan_id = ".$business_id;

	$result = mysql_query($check_if_code_exists);

	if(!$result)
	{
			// Email me the error
			//$from = "from: get_invite_code_marketing_error@problemio.com";  // From: webmaster@example.com'
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$subject = 'Error while getting invite code';
			//$contents = 'Hi, in get_invite_code_marketing.php, while getting existing invite code for business, did this sql: '.$check_if_code_exists.' and got this error: '.mysql_error();

			//mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
	  	while($row = mysql_fetch_assoc($result))
		{
			$invite_code = $row['invite_code'];
		}

		if ( !empty ( $invite_code ) && isset ( $invite_code ) && $invite_code != "NULL" )
		{
			echo $invite_code;
		}
		else
		{
			// If no invite code, create a new one and insert it into the db.
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$randomString = '';
			for ($i = 0; $i < 10; $i++)
			{
					$randomString .= $characters[rand(0, strlen($characters) - 1)];
			}

			$insert_invite_code = "update marketing_plans set invite_code = '".$randomString."' where marketing_plan_id = ".$business_id;

			$insert_result = mysql_query($insert_invite_code);

			if(!$insert_result)
			{
					// Email me the error
					//$from = "from: get_invite_code_mobile_error@problemio.com";  // From: webmaster@example.com'
					//$to_email_address = 'alex.genadinik@gmail.com';
					//$subject = 'Error inserting into problems';
					//$contents = 'Hi, in get_invite_code_marketing.php, while updating problems, did this sql: '.$insert_invite_code.' and got this error: '.mysql_error();

					//mail($to_email_address, $subject, $contents, $from);

					echo "update_error";
			}
			else
			{
				echo $randomString;
			}
		}
	}
}


?>
