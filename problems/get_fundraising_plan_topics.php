<?php
header('Content-type: application/json');

include '../connect.php';

// Now do the add-problem stuff
$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);

if ( empty ( $plan_id ) || !isset ( $plan_id ) )
{
	$error = "no_plan_id";
	echo $error;
}
else
{
	$sql = "select s.display_order, s.section_name, s.section_id , count(c.comment_id) AS comment_count from fundraising_sections s left outer join fundraising_sections_comments c ON (c.solution_part = s.section_id) AND c.plan_id = ".$plan_id." where display_order > -90 group by s.display_order, s.section_name, s.section_id order by display_order";

	$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_fundraising_plan_topics_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting fundraising_plan topics';
		//$contents = 'Hi, in get_fundraising_plan_topics.php, while getting all problems for user, did this sql: '.$sql.' and got this is the error: '.mysql_error();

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

				 // Now try to update the fundraising plan to set has_new_comments = false
				 $update_problem_no_new_comments = "update fundraising_plans set has_new_comments = 0 where plan_id = ".$plan_id;

				 $update_result = mysql_query($update_problem_no_new_comments);

				 if(!$update_result)
				 {
					 // Email me the error
					 //$from = "from: get_fundraising_plan_topics_error@problemio.com";  // From: webmaster@example.com'
					 //$to_email_address = 'alex.genadinik@gmail.com';
					 //$subject = 'Error updating fundraising plan no new comments';
					 //$contents = 'Hi, in get_fundraising_plan_topics.php, error while updating problem that there are no new comments. Did this sql: '.$update_problem_no_new_comments.' and got this is the error: '.mysql_error();

					 //mail($to_email_address, $subject, $contents, $from);
				 }
		}
		else
		{
			// No problems for this user.

			// First email me that this happened:
			//$from = "from: get_users_fundraising_topics_error@problemio.com";  // From: webmaster@example.com'
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$subject = 'No sections found for users';
			//$contents = 'Hi, in get_fundraising_plan_topics_mobile.php, while getting problems for user, no problems here is member id: '.$member_id;

			//mail($to_email_address, $subject, $contents, $from);

			// Now make the error
			$error = "no_solution_topics";
			echo $error;
		}
	}
}
?>

