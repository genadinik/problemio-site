<?php
include '../connect.php';

$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);

// Check for validity
if ( empty ( $plan_id ) || !isset ( $plan_id ) )
{
	$error = "no_plan_id";
	echo $error;
}
else
{
	if ( $plan_id == "email_in_diff_account" )
	{
		// EMAIL ME THAT THIS HAPPENED.

		//$from = "from: DOUBLE_EMAIL_ERROR@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error adding an email which already exists';
		//$contents = 'Error in get_fundraising_plan.php';

		//mail($to_email_address, $error_subject, $contents, $from);
	}


	// Now just get the problem by the ide
	$select_problem_by_id = "select name , privacy , platform , has_new_comments , member_id from fundraising_plans where plan_id = ".$plan_id;

	$result = mysql_query($select_problem_by_id);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_fundraisng_plan_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting a fundraising plan by id';
		//$contents = 'Hi, in get_fundraising_plan_mobile.php, while getting problems for user, did this sql: '.$select_problem_by_id.' and got this is the error: '.mysql_error()." with problem_id: ".$problem_id;

		//mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
			 	 while($row2 = mysql_fetch_assoc($result))
				 {
				 	$creator_member_id = $row2['member_id'];
			     }

				 mysql_data_seek($result, 0);


                 $rows = array();
                 while($r = mysql_fetch_assoc($result))
                 {
                     $rows[] = $r;

                     //$creator_member_id = $r['member_id'];
                 }

                 echo json_encode($rows);
		}
		else
		{
			// No problems for this user.
            //$from = "from: get_fundraising_plan_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No plan found for paln_id';
            //$contents = 'Hi, in get_fundraiisng_plan_mobile.php, while getting problems for id, no problems. Here is plan id: '.$plan_id.' and this is the sql: '.$select_problem_by_id;

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
			//error_log ( ".......no such problem");
            $error = "no_plan_for_id";
            echo $error;
		}
	}	// End of else for querying


	// NOW UPDATE THE DB TO SHOW THAT USER SAW BUSINESS
	//$update_comment_check = "update fundraising_comment_check set has_business_comment = 0 where member_id = ".$creator_member_id;

	//$update_result = mysql_query($update_comment_check);

	//if(!$update_result)
	//{
	//	// Email me the error
	//	$from = "from: get_fundraising_plan_error@problemio.com";  // From: webmaster@example.com'
	///	$to_email_address = 'alex.genadinik@gmail.com';
	//	$subject = 'Error updating fundraiisng comment check';
	//	$contents = 'Hi, in get_fundraising_mobile.php, while getting fundraising plans for user, did this sql: '.$update_comment_check.' and got this error: '.mysql_error();

	//	mail($to_email_address, $subject, $contents, $from);
	//}
}
?>
