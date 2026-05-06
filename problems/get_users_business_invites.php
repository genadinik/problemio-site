<?php
include '../connect.php';

$member_id = mysql_real_escape_string($_REQUEST['user_id']);

//error_log ( "1.......member id: ".$member_id );


if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "not_logged_in";
	echo $error;
}
else
{
	$select_member_problems = "select business_id , problem_title , is_private from business_invites
	left join problems on
	business_invites.business_id = problems.problem_id
	where member_id = ".$member_id;

	$result = mysql_query($select_member_problems);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_invited_problems_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting users problem invites';
		//$contents = 'Hi, in get_users_business_invites.php, while getting invited businesses for user, did this sql: '.$select_member_problems.' and got this is the error: '.mysql_error()." with user_id login: ".$member_id;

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
			//error_log ( ".......no such user");
            $error = "no_problems_for_user";
            echo $error;
		}
	}
}

?>
