<?php
include '../connect.php';

// Now do the add-problem stuff
$recent_topic_message_id = mysql_real_escape_string($_REQUEST['recent_topic_message_id']);
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);


if ( empty ( $comment ) || !isset ( $comment ) )
{
	//error_log ( ".......error validating the comment in edit_topic_comment_mobile.php - no comment");
	$error = "no_comment";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating the user in edit_topic_comment_mobile.php - no user id");
	$error = "no_user_id";
	echo $error;
}
else
if ( empty ( $recent_topic_message_id ) || !isset ( $recent_topic_message_id ) )
{
	//error_log ( ".......error validating the user in edit_topic_comment_mobile.php - no recent_topic_message_id id");
	$error = "no_recent_topic_message_id";
	echo $error;
}
else
{
    // Have to get the comment and make sure that the comment is by this user.
    $get_comment = "select comment , commenter_id from suggested_solution_comments where comment_id = ".$recent_topic_message_id;

	$result = mysql_query($get_comment);

	if(!$result)
	{
		// Email me the error
		//$from = "from: edit_topic_message_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting topic';
		//$contents = 'Hi, in edit_topic_comment_mobile.php, while getting all problems for user, did this sql: '.$get_comment.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
		    while($row = mysql_fetch_assoc($result))
		    {
		        $db_user_id = $row['commenter_id'];
		    }
		}
		else
		{
			// First email me that this happened:
            //$from = "from: get_topic_message_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No topic message found';
            //$contents = 'Hi, in edit_topic_comment_mobile.php, while getting a message for problem';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_topic_message";
            echo $error;
		}

		if ( $db_user_id == $member_id )
		{
		    // Delete the comment.
		    $update_comment_sql = 'update suggested_solution_comments set comment = "'.$comment.'" where comment_id = '.$recent_topic_message_id;

		    $result = mysql_query($update_comment_sql);

			if(!$result)
			{
					// Email me the error
					//$from = "from: update_topic_message_mobile_error@problemio.com";  // From: webmaster@example.com'
					//$to_email_address = 'alex.genadinik@gmail.com';
					//$subject = 'Error updating topic comment';
					//$contents = 'Hi, in update_topic_comment_mobile.php, while updating comment, did this sql: '.$update_comment_sql.' and got this is the error: '.mysql_error();

					//mail($to_email_address, $subject, $contents, $from);

					echo "update_error";
			}
			else
			{
               echo "200";
			}
		}
		else
		{
			echo "user_ids_dont_match";
		}
	}
}


?>
