<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);
$discussion_id = mysql_real_escape_string($_REQUEST['discussion_id']);
$orig_comment = $_REQUEST['comment'];

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $discussion_id ) || !isset ( $discussion_id ) )
{
	$error = "no_discussion_id";
	echo $error;
}
else
if ( empty ( $comment ) || !isset ( $comment ) )
{
	$error = "no_comment";
	echo $error;
}
else
{
    // Create a guid out of member_id and question.
    $md5c = md5($member_id.$plan_id.$comment.date("Y-m-d") );

	// All validated ok, now add to db.
	$sql = "insert into discussion_comments ( member_id , comment , discussion_id , date , guid ) values ( ".$member_id." ,'".$comment."' , ".$discussion_id." , NOW() , '".$md5c."' ) ";

	$result = mysql_query ( $sql );

	$new_discussion_id = mysql_insert_id();

	if(!$result)
	{
		$error_message = mysql_error( );

        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
            // Send me an email with the error:
            //$from = "from: add_discussion_comment_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error adding discussion comment';
            //$contents = 'Error in add_discussion_comment.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_adding_discussion_comment";
            echo $error;
        }
        else
        {

        }
	}
	else
	{
		// Query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , discussion_comment_id from discussion_comments
		left join users on
		discussion_comments.member_id = users.user_id where discussion_id = ".$discussion_id." order by discussion_comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

		$new_question_id = mysql_insert_id();

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_discussion_comment_error@problemio.com";
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting discussion comments';
            //$contents = 'Error in add_discussion_comment.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_plan_comments";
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
                //$from = "from: get_all_discussion_comments@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No discussion comments found';
                //$contents = 'Hi, in add_discussion_comment_mobile.php, while getting discussion comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_discussion_comments";
                echo $error;
            }
        }

        // Now email people who participated in this question and email them
        $get_question_members = "select user_id , first_name , discussion , email from discussions left join users on discussions.author_id = users.user_id where discussion_id = ".$discussion_id;

		$result = mysql_query ( $get_question_members );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_discussion_comment_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting asker id';
            //$contents = 'Error in add_discussion_comment_mobile.php - here is the sql: '.$get_question_members.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);
        }
        else
        {
        	if (mysql_num_rows($result) > 0 )
        	{
                while($row = mysql_fetch_assoc($result))
                {
                    $discussion = $row['discussion'];
                    $first_name = $row['first_name'];
                    $email = $row['email'];
                    $asker_id = $row['user_id'];
                    $device_id = $row['device_id'];


                    // Email only if the commenter is not the person who originally posted the question.

                        $from = "from: ProblemioApps@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = 'alex.genadinik@gmail.com';
                        $subject = 'Your discussion comment was made on one of our business apps';
                        $contents = 'Dear '.$first_name.',

There was an reply to your question:
'.$discussion_id.'

Here is the reply:
'.$orig_comment;


					mail( 'alex.genadinik@gmail.com', $subject, $contents, $from);
                }
        	}
        }
	}
}
?>