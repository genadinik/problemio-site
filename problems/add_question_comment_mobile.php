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
	//error_log ( ".......error validating the question in add_question_comment_mobile.php - no comment");

	$error = "no_comment";
	echo $error;
}
else
{
    // Create a guid out of member_id and question.
    date_default_timezone_set('America/New_York');
    $md5c = md5($member_id.$question_id.$comment.date("Y-m-d") );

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

		// Update the question last_update date
		$question_time_update = "update questions set date_updated = NOW() where question_id = ".$question_id;
		$result = mysql_query ( $question_time_update );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when updating question date';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$question_time_update.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);
        }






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






        // Now email people who participated in this question and email them
        $get_question_members = "select user_id , first_name , last_name , question , platform , email , device_id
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

                    if ( $asker_id != $member_id )
                    {
							mail($email, $subject, $contents, $from);

							if ( !empty ( $device_id ) && isset ( $device_id ) )
							{
								// NOW SEND PUSH NOTIFICATION!!!
								// Set POST variables
								$url = 'https://android.googleapis.com/gcm/send';

								//$message=array("Someone commented on your business." );
								$device_ids = array( $device_id );

								if ( $platform == "PREMIUM_android")
								{
									$authorization_key = 'AIzaSyDINWbFBaexu4SmlCe2b568C1d0YMJVfeU';
								}
								else
								if ( $platform == "android_marketing" )
								{
									$authorization_key = 'AIzaSyDkh_LyM1Nn-_MEOdRRG67D1hRSpoJVajk';
								}
								else
								if ( $platform == "android_fundraising" )
								{
									$authorization_key = 'AIzaSyANcg1QJ9g8OUgy-1zPXQrlWogtHf1NoS4';
								}
								else
								if ( $platform == "android_ideas" )
								{
									$authorization_key = 'AIzaSyCodh1iFmbNOUF1rog2FEEpnvFVSLouN5E';
								}
								else
								{
									$authorization_key = 'AIzaSyDQ2O8VYa_Ibr_EhE3XGMqB7YIzcyNlOnY';
								}

								$headers = array(
											'Authorization: key=' . $authorization_key ,
											'Content-Type: application/json'
										);

								$t_data = array();
								$t_data['message'] = 'Someone commented on your question.';
								$t_data['question_id'] = $question_id;
								$t_data['notification_type'] = "question";
								$t_data['question'] = $question;

								$t_json = array( 'registration_ids' => $device_ids , 'data' => $t_data );

								// Open connection
								$ch = curl_init();

								curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Authorization: key='.$authorization_key, 'Content-Type: application/json' ) );
								curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
								curl_setopt($ch, CURLOPT_POST, true);
								curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
								curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode( $t_json ) );

								curl_setopt($ch, CURLOPT_URL, $url);

								// Execute post
								$result = curl_exec($ch);

								if ($result === FALSE)
								{
									//die('Curl failed: ' . curl_error($ch));
								}

								// Close connection
								curl_close($ch);
							}
							else
							{
							    //  IOS Push notifications
// 							    if ( $platform == "ios_ideas" )
// 							    {
// 									iOSPushIdeasQuestionComment ( "New comment on a question you asked" ,
// 											$question , $question_id , $asker_id , FALSE);
// 							    }
// 							    else
// 								if ( $platform == "ios_marketing" )
// 							    {
// 									iOSPushMarketingQuestionComment ( "New comment on a question you asked" ,
// 											$question , $question_id , $asker_id , FALSE);
// 							    }
// 							    else
// 								if ( $platform == "ios_plan" )
// 							    {
// 									iOSPushBusinessPlanQuestionComment ( "New comment on a question you asked" ,
// 											$question , $question_id , $asker_id , FALSE);
// 							    }
							}
					}

					if ( $member_id != "1" )
					{
						mail( 'alex.genadinik@gmail.com', $subject, $contents, $from);
					}

					if ( $member_id == "1")
					{
						// COMMENT ADDED, NOW UPDATE THE COMMENTS TABLE
						$update_comments = "insert into comment_check (member_id , has_question_comment ) values ( ".$asker_id." , 1 ) ON DUPLICATE KEY UPDATE has_question_comment = 1";

						$update_comments_result = mysql_query ( $update_comments );

						if(!$update_comments_result)
						{
								 // Send me an email with the error:
								 //$from = "from: update_comment_check_error@problemio.com";  // From: webmaster@example.com
								 //$to_email_address = 'alex.genadinik@gmail.com';
								 //$error_subject = 'Error updating comment check';
								 //$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$update_comments.' and here is the error: '.mysql_error();

								 //mail($to_email_address, $error_subject, $contents, $from);
						}

						// ALSO UPDATE QUESTION TO SAY THAT IT HAS NEW COMMENTS.
						$update_question_with_comment = "update questions set has_new_comments = 1 where question_id = ".$question_id;

						$update_question_comment_result = mysql_query ( $update_question_with_comment );

						if(!$update_question_comment_result)
						{
							// Send me an email with the error:
							//$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
							//$to_email_address = 'alex.genadinik@gmail.com';
							//$error_subject = 'Error when updating question comment';
							//$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$update_question_with_comment.' and here is the error: '.mysql_error();

							//mail($to_email_address, $error_subject, $contents, $from);
						}
					}


                }
        	}
        }
	}

        // update user info
        //$update_name = 'update users set first_name = "'.$sent_name.'" where user_id = '.$member_id;

		//$update_name_result = mysql_query ( $update_name );

		//if(!$update_name_result)
		//{
		//	// Send me an email with the error:
		//	$from = "from: add_question_comment_mobile_error@problemio.com";  // From: webmaster@example.com
		//	$to_email_address = 'alex.genadinik@gmail.com';
		//	$error_subject = 'Error updating persons name';
		//	$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$update_name.' and here is the error: '.mysql_error();

		//	mail($to_email_address, $error_subject, $contents, $from);
		//}
}




?>
