<?php
include '../connect.php';

// Now do the add-problem stuff
$recent_topic_message_id = mysql_real_escape_string($_REQUEST['recent_topic_message_id']);



// Check if id not empty

$sql = "select comment from suggested_solution_comments where comment_id = ".$recent_topic_message_id;





$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_topic_message_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting topic error in mobile';
		//$contents = 'Hi, in get_topic_message_mobile.php, while getting all problems for user, did this sql: '.$sql.' and got this is the error: '.mysql_error();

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
            //$from = "from: get_topic_message_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No topic message found';
            //$contents = 'Hi, in get_topic_messagemobile.php, while getting a message for problem';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
			//error_log ( ".......no such user");
            $error = "no_topic_message";
            echo $error;
		}
	}
?>
