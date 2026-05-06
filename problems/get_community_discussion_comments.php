<?php
include '../connect.php';

// Now do the add-problem stuff
$discussion_id = mysql_real_escape_string($_REQUEST['discussion_id']);

if ( empty ( $discussion_id ) || !isset ( $discussion_id ) )
{
	$error = "no_discussion_id";
	echo $error;
}
else
{
		// Now query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , discussion_comment_id from discussion_comments
		left join users on
		discussion_comments.member_id = users.user_id where discussion_id = ".$discussion_id." order by discussion_comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: get_discussion_comments_mobile_error@problemio.com";
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting discussion comments';
            //$contents = 'Error in get_community_discussion_comments.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_comments";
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
                $error = "no_comments";
                echo $error;
            }
        }
}
?>

