<?php
include '../connect.php';

$plan_name = mysql_real_escape_string($_REQUEST["name"]);
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$name = mysql_real_escape_string($_REQUEST["person_name"]);
$email = mysql_real_escape_string($_REQUEST['email']);
$privacy = mysql_real_escape_string($_REQUEST['privacy']);
$platform = mysql_real_escape_string($_REQUEST['platform']);


//error_log ( "---------------------- test fundraising plan. Member id: ".$member_id." and email: ".$email." and privacy: ".$privacy);

if ( empty($privacy) || !isset ( $privacy ) )
{
	$privacy = "0";
}

// Validate the call
if ( empty ( $plan_name ) || !isset ( $plan_name ) )
{
	$post_data = array('error' => "no_plan_name");

	echo json_encode($post_data);
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$post_data = array('error' => "not_logged_in");

	echo json_encode($post_data);
}
else
{
	if ( $privacy == "0" )
	{
		if ( $email != "null" && !empty ( $email ) && isset ( $email ) )
		{
			// CHECK IF THIS EMAIL ACCOUNT IS ALREADY USED SOMEWHRE
			$select_if_person_exists = 'select user_id from users where email = "'.$email.'"';

			$check_result = mysql_query ( $select_if_person_exists );

			if(!$check_result)
			{
				//$from = "from: add_fundraising_plan_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error getting user by email';
				//$contents = 'Error in add_fundraising_plan_mobile.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

				//mail($to_email_address, $error_subject, $contents, $from);
			}
			else
			{
			   // IF THERE ARE MATCHES, THAT MEANS USER IS ALREADY IN DB
			   if (mysql_num_rows($check_result) > 0 )
			   {
					// GET USER ID TO CHECK LATER
					while($row = mysql_fetch_assoc($check_result))
					{
						 $existing_user_id = $row['user_id'];
					}
			   }
			}
		}
		else
		{
			$post_data = array('error' => "no_email_in_public_plan");

			echo json_encode($post_data);
		}
	}






    // IF THERE IS ANOTHER ASSOCIATED ACCOUNT
    if (  !empty ( $existing_user_id ) && isset ( $existing_user_id ) && $existing_user_id != $member_id )
    {
		$post_data = array('error' => "email_in_diff_account");

		echo json_encode($post_data);

		// EMAIL ME THAT THIS HAPPENED.
		$from = "from: DOUBLE_EMAIL_ERROR@problemio.com";  // From: webmaster@example.com
		$to_email_address = 'alex.genadinik@gmail.com';
		$error_subject = 'Error adding an email which already exists';
		$contents = 'Error in add_fundraising_plan.php - here is the passed member id: '.$member_id.' and the user id in the db: '.$existing_user_id.' and here is the email: '.$email.' and name: '.$name;

		mail($to_email_address, $error_subject, $contents, $from);
    }
	else
	{
		date_default_timezone_set('America/New_York');
	
		// Create a guid out of member_id and question.
		$md5c = md5($member_id.$plan_name.date("Y-m-d") );
		
		// Insert the problem into the database
		$insert_problem = "insert into fundraising_plans ( member_id , name , date , guid , privacy , platform , has_new_comments)
		values ( ".$member_id." , '".$plan_name."' , NOW() ,  '".$md5c."' , ".$privacy." , '".$platform."' , 0) ";

		$result = mysql_query ( $insert_problem );

		$new_problem_id = mysql_insert_id();

		if(!$result)
		{
			$pos = strpos ( $error_message ,  'Duplicate entry' );

			if($pos === false)
			{

			}
			else
			{
				// Send me an email with the error:
				//$from = "from: add_problem_ajax_mobile_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error when adding a DUPLICATE problem';
				//$contents = 'Error in add_problem_ajax_mobile.php - here is the sql: '.$insert_problem.' and here is the error: '.mysql_error();

				//mail($to_email_address, $error_subject, $contents, $from);

				// string needle found in haystack
				$error = "error_adding_fundraising_plan";
				echo $error;
			}
		}
		else
		{
			echo $new_problem_id; // ******************

			// Now email
			if ( $privacy == "0" )
			{
				$from = "from: New.FundraisingPlan@problemio.com";  // From: webmaster@example.com'
				$to_email_address = 'alex.genadinik@gmail.com';
				$error_subject = 'A new fundraising plan was added';
				$contents = 'Someone added a new problem.  Here is the name:

'.$plan_name;

				mail($to_email_address, $error_subject, $contents, $from);
			}
			else
			{

			}





			// TODO:
			if ( !empty ( $email ) && isset ( $email ) && $email != "null" && $privacy != "1" )
			{
				$check_email_in_db = 'select user_id , first_name from users where email = "'.$email.'"';

				$email_result = mysql_query ( $check_email_in_db );

				if(!$email_result)
				{
					//$from = "from: add_fundraising_plan_error@problemio.com";  // From: webmaster@example.com
					//$to_email_address = 'alex.genadinik@gmail.com';
					//$error_subject = 'Error selecting user by email';
					//$contents = 'Error in add_fundraising_plan.php - when trying to select the user by email, I get this error: '.mysql_error();

					//mail($to_email_address, $error_subject, $contents, $from);
				}
				else
				{
					// Check if there is more than 0 matches for this email.
					if (mysql_num_rows($email_result) > 0 )
					{
						// That means the email is already in the database. So just check if the current user id
						// is same as the user_id that is already being used by this email.

						// If its same, everything is ok, if it is not same, email me.

						 while($row = mysql_fetch_assoc($email_result))
						 {
								  $existing_email  = $row['email'];
								  $existing_first_name  = $row['first_name'];
								  $existing_user_id  = $row['user_id'];
						 }

						 if ( $existing_user_id == $member_id)
						 {
							 // That means its the current account and everything is ok and if name is same as passed in name, 							 // then I don't need to do anything because everything is set.
							 if ( $existing_first_name != $name )
							 {
								// TODO: only here I need to update the user to set his name right.
							 }
						 }
						 else
						 {
							 // Email me that the users current id is different from the id to which the same email was previously assigned.
							 //$from = "from: add_fundraising_plan_error@problemio.com";  // From: webmaster@example.com
							 //$to_email_address = 'alex.genadinik@gmail.com';
							 //$error_subject = 'Error when getting user';
							 //$contents = 'Error in add_business_mobile1.php - when trying to update the users information, their email seems to appear in two separate spots in the code base.  Here is member_id: '.$member_id.' and email: '.$email.' and name: '.$name;

							 //mail($to_email_address, $error_subject, $contents, $from);

							 // TODO: ....make sure this shit doesn't happen.
						 }
					}
					else
					{
						// Email is not in the database and I can proceed
						// UPDATE THE USER
						$update_user = 'update users set email = "'.$email.'" , first_name = "'.$name.'" where user_id = '.$member_id;

						$update_result = mysql_query ( $update_user );

						if(!$update_result)
						{
							// EMAIL ME THERE WAS AN ERROR
							//$from = "from: add_fundraising_plan_error@problemio.com";  // From: webmaster@example.com
							//$to_email_address = 'alex.genadinik@gmail.com';
							//$error_subject = 'Error updating user information';
							//$contents = 'Error in add_fundraising_plan_mobile.php - here is the sql: '.$update_user.' and here is the error: '.mysql_error();

							//mail($to_email_address, $error_subject, $contents, $from);
						}
					}
				}
			}
		} // END OF IF/ELSE
	}
}






// Check if this user is already in the database
  // If yes, see that his email is set. If set, don't change it.
  // If no, check if the email they gave exists anywhere in db already.
    // If no proceed to update
    // If yes, email me about it
// If no, send me an email about it.


?>
