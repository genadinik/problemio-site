<?php
include '../connect.php';

//require_once('iOSPush.php');


// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);
$question_id = mysql_real_escape_string($_REQUEST['question_id']);

$sent_name = mysql_real_escape_string($_REQUEST['name']);


$orig_comment = $_REQUEST['comment'];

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
if ( empty ( $comment ) || !isset ( $comment ) )
{
//	error_log ( ".......error validating the question in add_question_comment_mobile.php - no comment");

	$error = "no_comment";
	echo $error;
}
else
{
    // Create a guid out of member_id and question.
    $md5c = md5($member_id.$question_id.$comment.date_default_timezone_set("Y-m-d") );

	// All validated ok, now add to db.
	$sql = "insert into question_comments ( member_id , comment , question_id , date , guid ) values
	( ".$member_id." ,'".$comment."' , ".$question_id." , NOW() , '".$md5c."' ) ";

	$result = mysql_query ( $sql );

	$new_question_id = mysql_insert_id();

	if(!$result)
	{
		$error_message = mysql_error( );

        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when adding question comment';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_adding_question_comment";
            echo $error;
        }
        else
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error adding a DUPLICATE q comment';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

                 	// string needle found in haystack
            $error = "error_duplicate_problem";
            echo $error;
        }
	}
	else
	{
		// If no error just output the question

		// Query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , last_name ,
		question_comment_id from question_comments
		left join users on
		question_comments.member_id = users.user_id where question_id = ".$question_id." order by question_comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

		$new_question_id = mysql_insert_id();

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting question comments';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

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
                //$from = "from: get_all_question_comments_mobile_info@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No question comments found';
                //$contents = 'Hi, in add_question_comment_mobile.php, while getting question comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_question_comments";
                echo $error;
            }
        }



		// Create a new array to store sent emails.
		$emails_array = array();


        // Now email people who participated in this question and email them
        $get_question_members = "select user_id , first_name , question , platform , email , device_id
         from questions
         left join users on
         questions.member_id = users.user_id
         where question_id = ".$question_id;

		$result = mysql_query ( $get_question_members );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting asker id';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$get_question_members.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);
        }
        else
        {
        	if (mysql_num_rows($result) > 0 )
        	{
                while($row = mysql_fetch_assoc($result))
                {
                    $platform = $row['platform'];
                    $question = $row['question'];
                    $last_name = $row['last_name'];
                    $first_name = $row['first_name'];
                    $email = $row['email'];
                    $asker_id = $row['user_id'];
                    $device_id = $row['device_id'];


                    // Email only if the commenter is not the person who originally posted the question.

                        $from = "from: BusinessPlanApp@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = 'alex.genadinik@gmail.com';
                        $subject = 'Your question was answered on the Business Coach app';
                        $contents = 'Dear '.$first_name.',

Instructions for replying:
1) Open the app
2) Select the button for your questions
3) Select the question on which the comment was made
4) Use that screen to write your response, and use that screen as chat for continuing the conversation

There was an reply to your question:
'.$question.'

Here is the reply:
'.$orig_comment.'

----
Please log into the app to continue the conversation.

Sincerely,
The Problemio.com business app team.';

					// IF PERSON WHO ASKED IS NOT THE SAME WHO COMMENTED
                    if ( $asker_id != $member_id )
                    {
							mail($email, $subject, $contents, $from);

							// Add item to array
							array_push($emails_array, $email);
					}

					if ( $member_id != "1" )
					{
						mail( 'alex.genadinik@gmail.com', $subject, $contents, $from);
					}
                } // END OF WHILE
        	} // END OF CHECKING IF RESULT > 0
        } // END OF CHECKING IF NOT ERROR

        // NOW GET THE PEOPLE WHO COMMENTED ON THE QUESTION
        $get_question_commenters = "select user_id , first_name , email from question_comments left join users on question_comments.member_id = users.user_id where question_id = ".$question_id;

		$result = mysql_query ( $get_question_commenters );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting asker id';
            //$contents = 'Error in add_question_comment_community.php - here is the sql: '.$get_question_commenters.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);
        }
        else
        {
        	if (mysql_num_rows($result) > 0 )
        	{
                while($row = mysql_fetch_assoc($result))
                {
                    $first_name = $row['first_name'];
                    $email = $row['email'];
                    $commenter_id = $row['user_id'];

					// CHECK IF EMAIL IS NOT ALREADY IN THE LIST OF SENT EMAILS
					// IF NOT SEND.
					if ( ! in_array( $email, $emails_array ) )
					{
						// Add item to array
						array_push($emails_array, $email);

						// NOW SEND TO THIS EMAIL

												$subject = 'New comment on question in which you participated on the Problemio Business app';
$contents = 'Dear '.$first_name.',

There was an reply to your question:
'.$question.'

Here is the reply:
'.$orig_comment.'

Instructions for replying:
1) Open the app
2) Select the button for your questions
3) Select the question on which the comment was made
4) Use that screen to write your response, and use that screen as chat for continuing the conversation



----
Please log into the app to continue the conversation.

Sincerely,
The Problemio.com business app team.';

mail($email, $subject, $contents, $from);

					}

				}
			}
		}
	}
}
?>
