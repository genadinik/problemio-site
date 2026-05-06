<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);
$discussion_id = mysql_real_escape_string($_REQUEST['discussion_id']);
$sent_name = mysql_real_escape_string($_REQUEST['sent_name']);
$email = mysql_real_escape_string($_REQUEST['email']);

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
	// CHECK IF MEMBER HAS USER_ID SET WITH NAME/EMAIL. IF NOT UPDATE THEM.
	$select_if_person_exists = 'select first_name , email from users where user_id = '.$member_id;

	$check_result = mysql_query ( $select_if_person_exists );
	if(!$check_result)
	{
		//$from = "from: add_community_discussion_comment_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error getting user by user_id';
		//$contents = 'Error in add_community_discussion_comment_mobile.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);

		echo "duplicate_email";
	}
	else
	{
       // Check if there is more than 0 matches for this email.
       if (mysql_num_rows($check_result) > 0 )
       {
            // That means the email is already in the database. So just check if the current user id
            // is same as the user_id that is already being used by this email.

            // If its same, everything is ok, if it is not same, email me.
            while($row = mysql_fetch_assoc($check_result))
            {
                 $existing_email  = $row['email'];
                 $existing_first_name  = $row['first_name'];
                 $existing_user_id  = $row['user_id'];
            }
       }
	}

	// IF NO EMAIL , NAME - update.
	//if ( empty ( $existing_email ) || !isset ( $existing_email ) )
	//{
	//	$update_user = 'update users set email = "'.$email.'" , first_name = "'.$name.'" where user_id = '.$member_id;

	//	$update_result = mysql_query ( $update_user );

	//	if(!$update_result)
	//	{
	//		// EMAIL ME THERE WAS AN ERROR
	//		$from = "from: add_community_discussion_mobile_error@problemio.com";  // From: webmaster@example.com
	//		$to_email_address = 'alex.genadinik@gmail.com';
	//		$error_subject = 'Error updating user information';
	//		$contents = 'Error in add_community_discussion_mobile.php - here is the sql: '.$update_user.' and here is the error: '.mysql_error();

	//		mail($to_email_address, $error_subject, $contents, $from);
	//	}
	//}


    // Create a guid out of member_id and question.
    $md5c = md5($member_id.$discussion_id.$comment.date("Y-m-d") );

	// All validated ok, now add to db.
	$sql = "insert into discussion_comments ( member_id , comment , discussion_id , date , guid ) values
	( ".$member_id." ,'".$comment."' , ".$discussion_id." , NOW() , '".$md5c."' ) ";

	$result = mysql_query ( $sql );

	$new_question_id = mysql_insert_id();

	if(!$result)
	{
		$error_message = mysql_error( );

        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
            // Send me an email with the error:
            //$from = "from: add_discssion_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error adding discussion comment';
            //$contents = 'Error in add_communiy_discussion_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_adding_discussion_comment";
            echo $error;
        }
        else
        {
            // Send me an email with the error:
//            $from = "from: add_discussion_comment_mobile_error@problemio.com";  // From: webmaster@example.com
//            $to_email_address = 'alex.genadinik@gmail.com';
//            $error_subject = 'Error adding a DUPLICATE q comment';
//            $contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

//            mail($to_email_address, $error_subject, $contents, $from);

                 	// string needle found in haystack
            $error = "error_duplicate_problem";
            echo $error;
        }
	}
	else
	{
		// If no error just output the question

		// Query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , discussion_comment_id from discussion_comments
		left join users on
		discussion_comments.member_id = users.user_id where discussion_id = ".$discussion_id." order by discussion_comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

		$new_question_id = mysql_insert_id();

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_discussion_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting discussion comments';
            //$contents = 'Error in add_discussion_comment_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_discussion_comments";
            echo $error;
        }
        else
        {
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
                //$from = "from: get_discussion_comments@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No discussion comments found';
                //$contents = 'Hi, in add_discussion_comment_mobile.php, while getting discussion comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);
            }
        }

        // Now email people who participated in this question and email them
        $get_question_members = "select user_id , first_name , discussion , email , device_id from discussion_comments
        left join users on discussion_comments.member_id = users.user_id
        left join discussions on discussion_comments.discussion_id = discussions.discussion_id
        where discussion_comments.discussion_id = ".$discussion_id;

		$result = mysql_query ( $get_question_members );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_community_discussion_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting community discussion people';
            //$contents = 'Error in add_community_discussion_comment_mobile.php - here is the sql: '.$get_question_members.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);
        }
        else
        {
        	if (mysql_num_rows($result) > 0 )
        	{
        		$email_array = array( );

                while($row = mysql_fetch_assoc($result))
                {
					$commenter_id = $row['user_id'];
                    $discussion = $row['discussion'];
                    $first_name = $row['first_name'];
                    $user_email = $row['email'];
                    $device_id = $row['device_id'];

                    // Email only if the commenter is not the person who originally posted the question.

                        $from = "from: BusinessPlanApp@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = 'alex.genadinik@gmail.com';
                        $subject = 'A comment was made on a discussion in which you participated';
                        $contents = 'Dear '.$first_name.',

There was a comment on a discussion in which you have participated:
'.$discussion.'

Here is the comment:
'.$orig_comment.'

----
Please log into the app to continue the conversation.

Sincerely,
The Problemio.com business app team.';


                    if (in_array($user_email, $email_array))
                    {
                    		array_push($email_array, $user_email);

							mail($user_email, $subject, $contents, $from);

							if ( !empty ( $device_id ) && isset ( $device_id ) )
							{
								// NOW SEND PUSH NOTIFICATION!!!
								// Set POST variables
								$url = 'https://android.googleapis.com/gcm/send';

								//$message=array("Someone commented on your business." );
								$device_ids = array( $device_id );

								$headers = array(
											'Authorization: key=' . 'AIzaSyDQ2O8VYa_Ibr_EhE3XGMqB7YIzcyNlOnY',
											'Content-Type: application/json'
										);

								$t_data = array();
								$t_data['message'] = 'New comment on a discussion you participated in.';
								$t_data['discussion_id'] = $discussion_id;
								$t_data['notification_type'] = "daily_discussion";
								$t_data['discussion'] = $discussion;

								$t_json = array( 'registration_ids' => $device_ids , 'data' => $t_data );

								// Open connection
								$ch = curl_init();

								curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Authorization: key=AIzaSyDQ2O8VYa_Ibr_EhE3XGMqB7YIzcyNlOnY', 'Content-Type: application/json' ) );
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
					}
                } // LOOP ITERATION END
        	} // CLOSING THE IF FOR CHECKIGN IF THERE ARE COMMENTS

			if ( $member_id != "1" )
			{
				mail( 'alex.genadinik@gmail.com', $subject, $contents, $from);
			}


        } // END OF ELSE FOR MAKING SURE THERE IS NO ERROR IN THE QUERY
	}

        // update user info
        //$update_name = 'update users set first_name = "'.$sent_name.'" where user_id = '.$member_id;

		//$update_name_result = mysql_query ( $update_name );

		//if(!$update_name_result)
		//{
		//	// Send me an email with the error:
		//	$from = "from: add_community_discussion_comment_mobile_error@problemio.com";  // From: webmaster@example.com
		//	$to_email_address = 'alex.genadinik@gmail.com';
		//	$error_subject = 'Error updating persons name';
		//	$contents = 'Error in add_community_discussion_comment_mobile.php - here is the sql: '.$update_name.' and here is the error: '.mysql_error();

		//	mail($to_email_address, $error_subject, $contents, $from);
		//}
}
?>
