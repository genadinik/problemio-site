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
	// Now just get the problem by the ide
	$select_problem_by_id = "select name , privacy , member_id from marketing_plans where marketing_plan_id = ".$plan_id;

	$result = mysql_query($select_problem_by_id);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_marketing_plan_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting marketing plan';
		//$contents = 'Hi, in get_marketing_plan.php, while getting plan for user, did this sql: '.$select_problem_by_id.' and got this is the error: '.mysql_error()." with problem_id: ".$problem_id;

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
            //$from = "from: get_problem_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No problem found for problem_id';
            //$contents = 'Hi, in get_problem_mobile.php, while getting problems for id, no problems. Here is problem id: '.$problem_id;

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error

            $error = "no_plan_for_id";
            echo $error;
		}
	}	// End of else for querying
}
?>