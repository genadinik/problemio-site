<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);


if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "not_logged_in";
	echo $error;
}
else
{
//	$select_member_plans = "select plan_id , name , has_new_comments , privacy from fundraising_plans where member_id = ".$member_id;
	$select_member_plans = "select plan_id , name , date , platform , privacy from fundraising_plans where privacy = 0 order by date_updated desc , plan_id desc limit 200";

	$result = mysql_query($select_member_plans);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_users_fundraising_plans_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting users fundraising plans';
		//$contents = 'Hi, in get_users_fundraising_plans.php, while getting all plan for user, did this sql: '.$select_member_plans.' and got this is the error: '.mysql_error()." with user_id login: ".$member_id;

		//mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
                 $rows = array();
                 while($r = mysql_fetch_assoc($result))
                 {
                     $rows[] = $r;
                 }

                 echo json_encode($rows);
		}
		else
		{
			// No problems for this user.

			// First email me that this happened:
            //$from = "from: get_users_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No problems found for user';
            //$contents = 'Hi, in get_users_problems_mobile.php, while getting problems for user, no problemshere is member id: '.$member_id;

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error

            $error = "no_plans_for_user";
            echo $error;
		}
	}
}

?>
