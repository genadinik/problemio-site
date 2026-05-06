<?php
include '../connect.php';

// Now get params
$votes = mysql_real_escape_string($_REQUEST['votes']);
$member_id = mysql_real_escape_string($_REQUEST['member_id']);
$contest_entry = mysql_real_escape_string($_REQUEST['contest_entry']);
$vote_platform = mysql_real_escape_string($_REQUEST['vote_platform']);
$device_id = mysql_real_escape_string($_REQUEST['device_id']);



// Validate the call
if ( empty ( $votes ) || !isset ( $votes ) )
{
	$error = "no_votes";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $contest_entry ) || !isset ( $contest_entry ) )
{
	//error_log ( ".......error validating the comment in add_chat_comment_mobile.php - no comment");

	$error = "no_contest_entry";
	echo $error;
}
else
{
    // Create a guid out of member_id and question.
    $md5c = md5($member_id.$device_id.$contest_entry);

	// All validated ok, now add to db.
	$sql = "insert into contest_votes ( user_id , contest_entry_id , date , vote , device_id , platform ) values
	( ".$member_id." , ".$contest_entry." , NOW() , ".$votes." , '".$device_id."' ,  '".$vote_platform."' ) ";

	$result = mysql_query ( $sql );

	if(!$result)
	{
            // Send me an email with the error:
            $from = "from: add_contest_vote_mobile_error@problemio.com";  // From: webmaster@example.com
            $to_email_address = 'alex.genadinik@gmail.com';
            $error_subject = 'Error adding contest vote';
            $contents = 'Error in add_contest_vote.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            mail($to_email_address, $error_subject, $contents, $from);

            $error = "error_adding_contest_vote";
            echo $error;
	}
	else
	{
		echo "200";
		// EMAIL ME THAT SOMEONE MADE A CHAT
		if ( $member_id != "1" )
		{
            // Send me an email with the error:
            $from = "from: Vote@problemio.com";  // From: webmaster@example.com
            $to_email_address = 'alex.genadinik@gmail.com';
            $error_subject = 'New contest vote';
            $contents = 'SQL: '.$sql;

            mail($to_email_address, $error_subject, $contents, $from);
		}

		// Query for the new list of comments and return them as JSON.
		//$get_chat_comments_sql = "select users.user_id , comment , first_name , comment_id from chat_comments left join users on chat_comments.member_id = users.user_id order by comment_id desc" ;

		//$result = mysql_query ( $get_chat_comments_sql );

        //if(!$result)
        //{
            // Send me an email with the error:
            //$from = "from: add_chat_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting chat comments';
            //$contents = 'Error in add_chat_comment_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            //$error = "error_getting_chat_comments";
            //echo $error;
        //}
        //else
        //{
            // Return JSON here :)
            //if (mysql_num_rows($result) > 0 )
            //{
            //         $rows = array();
            //         while($r = mysql_fetch_assoc($result))
            //         {
            //             $rows[] = $r;
            //         }

            //         echo json_encode($rows);
            //}
            //else
            //{
                //$from = "from: get_chat_comments_mobile@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No chat comments found';
                //$contents = 'Hi, in add_chat_comment_mobile.php, while getting comments, no records found with sql: '.$get_chat_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
              //  $error = "no_chat_comments";
              //  echo $error;
            //}
        //}
	}
}




?>
