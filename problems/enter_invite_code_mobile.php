<?php
include '../connect.php';

// Now do the add-problem stuff
$invite_code = mysql_real_escape_string($_REQUEST['invite_code']);
$user_id = mysql_real_escape_string($_REQUEST['user_id']);

if ( empty ( $invite_code ) || !isset ( $invite_code ) )
{
	//error_log ( ".......error validating the invite code in enter_code_mobile.php - no invite_code");
	$error = "no_invite_code";
	echo $error;
}
else
if ( empty ( $user_id ) || !isset ( $user_id ) )
{
	//error_log ( ".......error validating the user_id in enter_code_mobile.php - no invite_code");
	$error = "not_logged_in";
	echo $error;
}
else
{
    // Get existing invite code.
    $get_comment = 'select problem_id from problems where invite_code = "'.$invite_code.'"';

	$result = mysql_query($get_comment);

	if(!$result)
	{
		// Email me the error
		//$from = "from: enter_invite_code_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting invite code';
		//$contents = 'Hi, in enter_invite_code_mobile.php, while getting invite code for business, did this sql: '.$get_comment.' and got this error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
                 //$rows = array();
                 //while($r = mysql_fetch_assoc($result))
                 //{
                 //    $rows[] = $r;
                 //}

                 //echo json_encode($rows);

		    while($row = mysql_fetch_assoc($result))
		    {
		        $problem_id = $row['problem_id'];
		    }

		    echo $problem_id;

		    // ADD USER INVITE RECORD INTO DB.
		    $sql = "insert into business_invites ( business_id , member_id , date ) values ( ".$problem_id." , ".$user_id."  , NOW() ) ";

			$result = mysql_query($sql);

			if(!$result)
			{
				// Email me the error
				//$from = "from: enter_invite_code_mobile_error@problemio.com";  // From: webmaster@example.com'
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$subject = 'Error adding invite code to db';
				//$contents = 'Hi, in enter_invite_code_mobile.php, while adding invite code for business, did this sql: '.$sql.' and got this error: '.mysql_error();

				//mail($to_email_address, $subject, $contents, $from);
			}
		}
		else
		{
			//error_log ( ".....no matching problem");
			echo 'no_matching_problem';
		}
	}
}


?>
