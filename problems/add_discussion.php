<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);


// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $comment ) || !isset ( $comment ) )
{
	$error = "no_plan";
	echo $error;
}
else
{
	if($member_id == "1" )
	{
		// Create a guid out of member_id and question.
		$md5c = md5($member_id.$comment);

		// All validated ok, now add to db.
		$sql = "insert into discussions ( author_id , discussion , date ,  guid ) values ( ".$member_id." ,'".$comment."' , NOW() , '".$md5c."'  ) ";

		$result = mysql_query ( $sql );

		$new_question_id = mysql_insert_id();

		if(!$result)
		{
			$error_message = mysql_error( );

			$pos = strpos ( $error_message ,  'Duplicate entry' );

			if($pos === false)
			{
				 // Send me an email with the error:
				 //$from = "from: add_discussion_error@problemio.com";  // From: webmaster@example.com
				 //$to_email_address = 'alex.genadinik@gmail.com';
				 //$error_subject = 'Error adding discussion';
				 //$contents = 'Error in add_discussion.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();
//
				 //mail($to_email_address, $error_subject, $contents, $from);
			}
		}
    }
    else
    {

    }
}
?>







