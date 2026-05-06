<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['commenter_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);

$orig_comment = $_REQUEST['comment'];

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $comment ) || !isset ( $comment ) )
{
	//error_log ( ".......error validating the comment in add_chat_comment_mobile.php - no comment");

	$error = "no_comment";
	echo $error;
}
else
{
    // Create a guid out of member_id and question.
    //$md5c = md5($member_id.$question_id.$comment.date("Y-m-d") );

	// All validated ok, now add to db.
	$sql = "insert into chat_comments ( member_id , comment , date ) values
	( ".$member_id." ,'".$comment."' , NOW() ) ";

	$result = mysql_query ( $sql );

	if(!$result)
	{
            // Send me an email with the error:
            //$from = "from: add_chat_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error adding chat comment';
            //$contents = 'Error in add_chat_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            $error = "error_adding_chat_comment";
            echo $error;
	}
	else
	{
		// EMAIL ME THAT SOMEONE MADE A CHAT
		if ( $member_id != "1" )
		{
            // Send me an email with the error:
            $from = "from: Chat@problemio.com";  // From: webmaster@example.com
            $to_email_address = 'alex.genadinik@gmail.com';
            $error_subject = 'New chat message';
            $contents = 'Message: '.$comment.' by: '.$member_id;

            mail($to_email_address, $error_subject, $contents, $from);
		}

		// Query for the new list of comments and return them as JSON.
		$get_chat_comments_sql = "select users.user_id , comment , first_name , comment_id from chat_comments left join users on chat_comments.member_id = users.user_id order by comment_id desc" ;

		$result = mysql_query ( $get_chat_comments_sql );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_chat_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting chat comments';
            //$contents = 'Error in add_chat_comment_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_chat_comments";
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
                //$from = "from: get_chat_comments_mobile@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No chat comments found';
                //$contents = 'Hi, in add_chat_comment_mobile.php, while getting comments, no records found with sql: '.$get_chat_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_chat_comments";
                echo $error;
            }
        }
	}
}




?>
