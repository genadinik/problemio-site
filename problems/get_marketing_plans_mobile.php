<?php
include '../connect.php';


error_log ( ".......IN MARKETING PLANS");


$user_id = mysql_real_escape_string($_REQUEST['user_id']);

if ( empty ( $user_id ) || !isset ( $user_id ) )
{
error_log ( ".......IN MARKETING PLANS - 1");

	$error = "no_user_id";
	echo $error;
}
else
{
error_log ( ".......IN MARKETING PLANS - 1.1");
	$sql = "select first_name , marketing_plan_id , name , member_id , has_new_comments , privacy from marketing_plans
	left join users on
	marketing_plans.member_id = users.user_id
	where marketing_plans.member_id = ".$user_id." order by marketing_plan_id asc";

	$result = mysql_query($sql);

	if(!$result)
	{
	error_log ( ".......IN MARKETING PLANS - 2");
		// Email me the error
		//$from = "from: get_marketing_plans_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting users markting plans';
		//$contents = 'Hi, in get_marketing_plans.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

		$error = "database_error";
		echo $error;
	}
	else
	{
	    error_log ( ".......IN MARKETING PLANS - 3");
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
		    error_log ( ".......IN MARKETING PLANS - 4");
			// No solutions for this problem, email me that this happened:
            //$from = "from: get_questions_by_user_info@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No questions by member found';
            //$contents = 'Hi, in get_questions_by_user_mobile.php, while getting questions by user, no questions found by p user_id: '.$user_id. ' and sql: '.$sql;

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_plans_by_user";
            echo $error;
		}
	}
}

?>

