<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);


$sql = "select display_order , section_name , solution_section_id from solution_sections where display_order > -90 order by display_order";


//select s.display_order, s.section_name, s.solution_section_id ,count(c.comment_id)
//AS comment_count
//from solution_sections s
//left outer join suggested_solution_comments c
//ON (c.solution_part = s.solution_section_id) AND problem_id = 400
//group by s.display_order, s.section_name, s.solution_section_id
//order by display_order;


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
			//error_log ( ".......no such user");
            $error = "no_solution_topics";
            echo $error;
		}
	}
?>
