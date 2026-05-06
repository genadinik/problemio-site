<?php
include '../connect.php';

$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$question_id = mysql_real_escape_string($_REQUEST['question_id']);

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $question_id ) || !isset ( $question_id ) )
{
	$error = "no_question_id";
	echo $error;
}
else
{
		// Now query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , last_name ,
		question_comment_id from question_comments
		left join users on
		question_comments.member_id = users.user_id where question_id = ".$question_id." order by question_comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: get_question_comments_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting question comments';
            //$contents = 'Error in get_question_comments_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_question_comments";
            echo $error;
        }
        else
        {
            // Return JSON here :)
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
                // No solutions for this problem, email me that this happened:
                //$from = "from: get_question_comments_mobile_info@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No question comments';
                //$contents = 'Hi, in add_question_comment_mobile.php, while getting question comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_question_comments";
                echo $error;
            }
        }

        // NOW UPDATE THIS QUESTION TO SHOW THAT THERE ARE NO NEW COMMENTS
		$update_question_with_comment = "update questions set has_new_comments = 0 where question_id = ".$question_id;

		$update_question_comment_result = mysql_query ( $update_question_with_comment );

		if(!$update_question_comment_result)
		{
			// Send me an email with the error:
			//$from = "from: get_question_comments_mobile_error@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error when updating question comment';
			//$contents = 'Error in get_question_comments_mobile.php - here is the sql: '.$update_question_with_comment.' and here is the error: '.mysql_error();

			//mail($to_email_address, $error_subject, $contents, $from);
		}


		// NOW UPDATE COMMENT_CHECK TABLE TO SHOW THERE ARE NO NEW COMMENTS
		if ( $member_id != "1" )
		{
			$update_comment_check = "update comment_check set has_question_comment = 0 where member_id = ".$member_id;

			$update_result = mysql_query($update_comment_check);

			if(!$update_result)
			{
				// Email me the error
				//$from = "from: get_problem_mobile_error@problemio.com";  // From: webmaster@example.com'
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$subject = 'Error updating comment check';
				//$contents = 'Hi, in get_problem_mobile.php, while getting problems for user, did this sql: '.$update_comment_check.' and got this error: '.mysql_error();

				//mail($to_email_address, $subject, $contents, $from);
			}
		}


}

?>
