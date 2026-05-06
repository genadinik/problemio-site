<?php
include '../connect.php';

// Now do the add-problem stuff
$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);

if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	$error = "no_problem_id";
	echo $error;
}
else
{
	$sql = "select s.display_order, s.section_name, s.solution_section_id ,count(c.comment_id)
	AS comment_count
	from solution_sections s
	left outer join suggested_solution_comments c
	ON (c.solution_part = s.solution_section_id) AND problem_id = ".$problem_id."
	where display_order > -90
	group by s.display_order, s.section_name, s.solution_section_id
	order by display_order";

//$sql = "select display_order , section_name , solution_section_id from solution_sections where display_order > -90 order by display_order";

	$result = mysql_query($sql);

		if(!$result)
		{
			// Email me the error
			//$from = "from: get_discussion_topics_mobile_error@problemio.com";  // From: webmaster@example.com'
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$subject = 'Error while getting solution_sections in mobile';
			//$contents = 'Hi, in get_discussion_topics_mobile.php, while getting all problems for user, did this sql: '.$sql.' and got this is the error: '.mysql_error();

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

					 // Now try to update the problem to set has_new_comments = false
					 $update_problem_no_new_comments = "update problems set has_new_comments = 0 where problem_id = ".$problem_id;

					 $update_result = mysql_query($update_problem_no_new_comments);

					 if(!$update_result)
					 {
						 // Email me the error
						 //$from = "from: get_discussion_topics_mobile_error@problemio.com";  // From: webmaster@example.com'
						 //$to_email_address = 'alex.genadinik@gmail.com';
						 //$subject = 'Error while updating users no new comments';
						 //$contents = 'Hi, in get_discussion_topics_mobile.php, error while updating problem that there are no new comments. Did this sql: '.$update_problem_no_new_comments.' and got this is the error: '.mysql_error();

						 //mail($to_email_address, $subject, $contents, $from);
					 }
			}
			else
			{
				// No problems for this user.

				// First email me that this happened:
				//$from = "from: get_users_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$subject = 'No problems found for user';
				//$contents = 'Hi, in get_users_problems_mobile.php, while getting problems for user, no problems here is member id: '.$member_id;

				//mail($to_email_address, $subject, $contents, $from);

				// Now make the error
				$error = "no_solution_topics";
				echo $error;
			}
		}
}
?>

