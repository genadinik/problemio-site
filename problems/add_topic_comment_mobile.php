<?php
include '../connect.php';
//require_once('iOSPush.php');

$send_comment = $_REQUEST['comment'];

$comment = mysql_real_escape_string($_REQUEST['comment']);
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);
$recent_topic_id = mysql_real_escape_string($_REQUEST['recent_topic_id']);

// Now validate
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $comment ) || !isset ( $comment ) )
{
	$error = "no_comment";
	echo $error;
}
else
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $recent_topic_id ) || !isset ( $recent_topic_id ) )
{
	//error_log ( ".......error validating add_topic_comment_mobile.php - no recent_topic_id");

	$error = "no_recent_topic_id";
	echo $error;
}
else
{
	// Create a guid out of member_id and question.
	date_default_timezone_set('America/New_York');
	$md5c = md5($member_id.$comment.$problem_id.date("Y-m-d") );

	// All ok, now add the comment.
	$insert_suggested_solution_comment = "insert into suggested_solution_comments (problem_id , commenter_id, comment, solution_part , date , guid, suggested_solution_id) values ( ".$problem_id." ,  ".$member_id." , '".$comment."' , ".$recent_topic_id.",
	NOW() , '".$md5c."' , 0 )" ;

	$result = mysql_query ( $insert_suggested_solution_comment );

	if(!$result)
	{
		$error_message = mysql_error( );

        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
             // Send me an email with the error:
             $from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
             $to_email_address = 'alex.genadinik@gmail.com';
             $error_subject = 'Error happened when adding a topic comment';
             $contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$insert_suggested_solution_comment.' and here is the error: '.mysql_error();

             mail($to_email_address, $error_subject, $contents, $from);

             // Make an error message
             $error = "error_adding_suggested_solution_comment";
             echo $error;
        }
        else
        {
            // Send me an email with the error:
            //$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error when adding a DUPLICATE topic comment mobile';
            //$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$insert_problem.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_duplicate_topic_comment";
            echo $error;
        }
	}
	else
	{
		// If no problems adding the comment, do the following:
		$section_name = "";

		// All ok, now add the comment.
		$select_section_name = "select section_name from solution_sections where solution_section_id = ".$recent_topic_id ;

		$section_result = mysql_query ( $select_section_name );

		if(!$section_result)
		{
			// Send me an email with the error:
			//$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error happened when getting section name';
			//$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$select_section_name.' and here is the error: '.mysql_error();

			//mail($to_email_address, $error_subject, $contents, $from);
		}
		else
		{
			if (mysql_num_rows($section_result) > 0 )
			{
				while($row = mysql_fetch_assoc($section_result))
				{
					$section_name = $row['section_name'];
				}
			}
			else
			{
				// Send me an email with the error:
				//$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error happened when getting section name';
				//$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$select_section_name;

				//mail($to_email_address, $error_subject, $contents, $from);
			}

			// Now UPSERT the problem/business table and set that there are new comments.
			$update_new = "update problems set has_new_comments = 1 , date_updated = NOW() where problem_id = ".$problem_id;

        	$new_result = mysql_query ( $update_new );

			if(!$new_result)
			{
				// Send me an email with the error:
				//$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error happened when updating problem to new';
				//$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$update_new.' and here is the error: '.mysql_error();

				//mail($to_email_address, $error_subject, $contents, $from);
			}
		}

			// Now email person who created this business.
			$select_people_who_follow_problem = "select first_name , email , user_id , device_id , problem_title , platform , is_private from problems left join users on problems.creator_member_id = users.user_id where problem_id = ".$problem_id;

			$followers_result = mysql_query ( $select_people_who_follow_problem );

            if(!$followers_result)
            {
                // Send me an email with the error:
                //$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when getting the problem author';
                //$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$select_people_who_follow_problem.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
            }
            else
            {
                // No error, lets loop through results.
                if (mysql_num_rows($followers_result) > 0 )
                {
                    while($row = mysql_fetch_assoc($followers_result))
                    {
                        $platform = $row['platform'];
                        $follower_member_id = $row['user_id'];
                        $first_name = $row['first_name'];
                        $business_private = $row['is_private'];
                        $email = $row['email'];
                        $problem_title = $row['problem_title'];
                        $device_id = $row['device_id'];

                        // Now send the email
                        $from = "from: BusinessPlanApp@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = $email;
                        $error_subject = 'New comment on a business you posted';
                        $contents = '
Hi '.$first_name.',

A new comment was made for a business you have posted on the Business Plan and Coach mobile app.

Instructions for replying:
1) Open the app
2) Select the button for your business plans
3) Select the business plan on which the comment was made
4) Select the plan section of the new comment
5) Use that screen to write your response and as chat for further conversation


Your business:
'.$problem_title.'

This is the section of the business discussion:
'.$section_name.'

Comment that was made:
'.$send_comment.'


----
Please visit the app to continue the discussion.

Sincerely,
The Business Coach Team';
					} // end of while


					// Makes sure the email isn't sent to a person about his own posting
					if ( $member_id != $follower_member_id )
					{
							mail($to_email_address, $error_subject, $contents, $from);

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
								if ( $platform == "PREMIUM_android_ideas" )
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
								$t_data['message'] = 'Someone commented on your business.';
								$t_data['recent_problem_id'] = $problem_id;
								$t_data['recent_topic_id'] = $recent_topic_id;
								$t_data['recent_topic_name'] = $section_name;

								$t_data['notification_type'] = "business";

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
								// NOW DO THIS FOR IOS

							    if ( $platform == "ios_ideas" )
							    {
// 									iOSPushNotification ( "New comment on a business you are planning in which you chose the option to get advice" ,
// 									"topic_comment",
// 									$problem_title ,
// 									$problem_id ,
// 									$recent_topic_id ,
// 									$section_name
// 									);
							    }
							    else
							    if ( $platform == "ios" )
							    {
									//iOSPushNotification ( "Someone posted a comment on a business you are planning in which you chose the advice option." , $follower_member_id );
								}
							}


//////////////
// FOR IOS: http://problemio.com/problems/iOSPush.php?comment=Someone who is trying to help you plan your business has posted a comment on a business you are planning&user_id=14835

					} // END OF PUSH NOTIFICATIONS

					if ( $business_private == "0" && $member_id != "1")
  				    {
						mail('alex.genadinik@gmail.com', $error_subject, $contents, $from);
					}

					if ( $business_private == "0" && $member_id == "1")
					{
						// COMMENT ADDED, NOW UPDATE THE COMMENTS TABLE
						$update_comments = "insert into comment_check (member_id , has_business_comment ) values ( ".$follower_member_id." , 1 ) ON DUPLICATE KEY UPDATE has_business_comment = 1";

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
					}




            }	// End of if
            else
            {
            	// This is executed when there is no people found..error in the comment above.........
                //$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when getting the problem author';
                //$contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$select_people_who_follow_problem.' and there was no error, but it returned zero rows';

                //mail($to_email_address, $error_subject, $contents, $from);
            }

	} // End of else

}





	// Now get the existing comments so that they can be displayed again
	$sql = "select comment_id , suggested_solution_comments.problem_id , commenter_id , comment , solution_part , suggested_solution_comments.date , first_name , last_name , is_private from suggested_solution_comments
	left join users on suggested_solution_comments.commenter_id = users.user_id
	left join problems on
	suggested_solution_comments.problem_id = problems.problem_id
	where suggested_solution_comments.problem_id = ".$problem_id." and solution_part = ".$recent_topic_id." order by comment_id desc";

$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		$from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting discussion comments add_topic_comment_mobile';
		$contents = 'Hi, in add_topic_comment_mobile.php, while getting topic comments, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
                 $rows = array();
                 while($r = mysql_fetch_assoc($result))
                 {
                     $rows[] = $r;
                 }

                 echo json_encode($rows);
		}
	}	// end of else
}
?>
