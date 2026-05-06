<?php
include '../connect.php';

$send_comment = $_REQUEST['comment'];

$comment = mysql_real_escape_string($_REQUEST['comment']);
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);
$topic_id = mysql_real_escape_string($_REQUEST['topic_id']);

//              $from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
//              $to_email_address = 'alex.genadinik@gmail.com';
//              $error_subject = 'Error happened adding marketing topic comment';
//              $contents = 'Error in add_marketing_plan_comment_android.php - here is the comment: '.$comment.' and member id: '.$member_id.' and plan_id: '.$plan_id.' and topic_id: '.$topic_id;
// 
//              mail($to_email_address, $error_subject, $contents, $from);

// Now validate
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//$error = "no_member_id";
	//echo $error;

	echo json_encode(array("result" => "error", "data" => "no_member_id"));

}
else
if ( empty ( $comment ) || !isset ( $comment ) )
{
//	$error = "no_comment";
//	echo $error;

	echo json_encode(array("result" => "error", "data" => "no_comment"));
}
else
if ( empty ( $plan_id ) || !isset ( $plan_id ) )
{
	echo json_encode(array("result" => "error", "data" => "no_plan_id"));

}
else
if ( empty ( $topic_id ) || !isset ( $topic_id ) )
{
	//$error = "no_recent_topic_id";
	//echo $error;
	echo json_encode(array("result" => "error", "data" => "no_recent_topic_id"));

}
else
{
	date_default_timezone_set('America/New_York');
	// Create a guid out of member_id and question.
	$md5c = md5($member_id.$comment.$topic_id.$plan_id.date("Y-m-d") );

	// All ok, now add the comment.
	$insert_suggested_solution_comment = "insert into marketing_sections_comments  (plan_id , commenter_id, comment, solution_part , date , guid) values ( ".$plan_id." ,  ".$member_id." , '".$comment."' , ".$topic_id.", NOW() , '".$md5c."' )" ;

//              $from = "from: add_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com
//              $to_email_address = 'alex.genadinik@gmail.com';
//              $error_subject = '1Error happened adding marketing topic comment';
//              $contents = '111Error in add_marketing_topic_comment_mobile.php - here is the sql: '.$insert_suggested_solution_comment.' and here is the error: '.mysql_error();
// 
//              mail($to_email_address, $error_subject, $contents, $from);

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
             $error_subject = 'Error happened adding marketing topic comment';
             $contents = 'Error in add_marketing_topic_comment_mobile.php - here is the sql: '.$insert_suggested_solution_comment.' and here is the error: '.mysql_error();

             mail($to_email_address, $error_subject, $contents, $from);

             // Make an error message
			echo json_encode(array("result" => "error", "data" => "error_adding_suggested_solution_comment"));
        }
        else
        {
            // Send me an email with the error:
            //$from = "from: add_marketing_topic_comment@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error when adding a DUPLICATE topic comment mobile';
            //$contents = 'Error in add_marketing_comment.php - here is the sql: '.$insert_problem.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            //$error = "error_duplicate_topic_comment";
            //echo $error;

			//$post_data = array('error' => "error_duplicate_topic_comment");
			//echo json_encode($post_data);

			echo json_encode(array("result" => "error", "data" => "error_duplicate_topic_comment"));
        }
	}
	else
	{
		// If no problems adding the comment, do the following:
		$section_name = "";

		// All ok, now add the comment.
		$select_section_name = "select section_name from marketing_sections where section_id = ".$topic_id ;

		$section_result = mysql_query ( $select_section_name );

		if(!$section_result)
		{
			// Send me an email with the error:
			//$from = "from: add_marketing_topic_comment@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error getting section name';
			//$contents = 'Error in add_marketing_topic.php - here is the sql: '.$select_section_name.' and here is the error: '.mysql_error();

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
				//$from = "from: add_marketing_topic_comment_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error happened getting section name';
				//$contents = 'Error in add_marketing_comment.php - here is the sql: '.$select_section_name;

				//mail($to_email_address, $error_subject, $contents, $from);
			}

			// Now UPSERT the problem/business table and set that there are new comments.
			$update_new = "update marketing_plans set has_new_comments = 1 where marketing_plan_id = ".$plan_id;

        	$new_result = mysql_query ( $update_new );

			if(!$new_result)
			{
				// Send me an email with the error:
				//$from = "from: add_marketing_comment_error@problemio.com";  // From: webmaster@example.com
				//$to_email_address = 'alex.genadinik@gmail.com';
				//$error_subject = 'Error happened when updating marketing plan to new';
				//$contents = 'Error in add_marketing_comment.php - here is the sql: '.$update_new.' and here is the error: '.mysql_error();

				//mail($to_email_address, $error_subject, $contents, $from);
			}
		}

			// Now email person who created this business.
			$select_people_who_follow_problem = "select first_name , email , user_id , device_id , name , privacy from marketing_plans left join users on marketing_plans.member_id = users.user_id where marketing_plan_id = ".$plan_id;

			$followers_result = mysql_query ( $select_people_who_follow_problem );

            if(!$followers_result)
            {
                // Send me an email with the error:
                //$from = "from: add_marketingg_topic_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error getting the marketing plan author';
                //$contents = 'Error in add_marketing_plan_comment_new.php - here is the sql: '.$select_people_who_follow_problem.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
            }
            else
            {
                // No error, lets loop through results.
                if (mysql_num_rows($followers_result) > 0 )
                {
                    while($row = mysql_fetch_assoc($followers_result))
                    {
                        $follower_member_id = $row['user_id'];
                        $first_name = $row['first_name'];
                        $business_private = $row['privacy'];
                        $email = $row['email'];
                        $plan_name = $row['name'];
                        $device_id = $row['device_id'];

                        // Now send the email
                        $from = "from: MarketingApp@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = $email;
                        $error_subject = 'New comment on your marketing plan';
                        $contents = '
Hi '.$first_name.',

A new comment was made for a marketing plan you have posted on the Marketing plan app.

Instructions for replying:
1) Open the app
2) Select the button for your marketing plans
3) Select the marketing plan on which the comment was made
4) Select the plan section of the new comment
5) Use that screen to write your response and as chat for further conversation

Your plan name:
'.$plan_name.'

This is the section of the marketing plan:
'.$section_name.'

Comment that was made:
'.$send_comment.'

----
Please visit the app to continue the discussion.

Sincerely,
The Marketing App Team';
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

								$device_ids = array( $device_id );

								$headers = array(
											'Authorization: key=' . 'AIzaSyDkh_LyM1Nn-_MEOdRRG67D1hRSpoJVajk',
											'Content-Type: application/json'
										);

								$t_data = array();
								$t_data['message'] = 'Someone commented on your business.';
								$t_data['notification_type'] = 'plan';
								$t_data['plan_name'] = $plan_name;
								$t_data['plan_id'] = $plan_id;
								$t_data['topic_id'] = $topic_id;
								$t_data['topic_name'] = $section_name;

								$t_json = array( 'registration_ids' => $device_ids , 'data' => $t_data );

								// Open connection
								$ch = curl_init();

								curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Authorization: key=AIzaSyDkh_LyM1Nn-_MEOdRRG67D1hRSpoJVajk', 'Content-Type: application/json' ) );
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
//							else
//							{
//								// NOW DO THIS FOR IOS
//								iOSPushNotification ( "Someone posted a comment on your marketing plan in which you chose the option to get advice ." ,
//								$follower_member_id );
//							}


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
						//$update_comments = "insert into comment_check (member_id , has_business_comment ) values ( ".$follower_member_id." , 1 ) ON DUPLICATE KEY UPDATE has_business_comment = 1";

						//$update_comments_result = mysql_query ( $update_comments );

						//if(!$update_comments_result)
						//{
						//		 // Send me an email with the error:
						//		 $from = "from: update_comment_check_error@problemio.com";  // From: webmaster@example.com
						//		 $to_email_address = 'alex.genadinik@gmail.com';
						//		 $error_subject = 'Error updating comment check';
						//		 $contents = 'Error in add_topic_comment_mobile.php - here is the sql: '.$update_comments.' and here is the error: '.mysql_error();

						//		 mail($to_email_address, $error_subject, $contents, $from);
						//}
					}




            }	// End of if
            else
            {
            	// This is executed when there is no people found..error in the comment above
                //$from = "from: add_marketing_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error getting the marketing plan author';
                //$contents = 'Error in add_marketing_topic_comment_mobile.php - here is the sql: '.$select_people_who_follow_problem.' and there was no error, but it returned zero rows';

                //mail($to_email_address, $error_subject, $contents, $from);
            }

	} // End of else

}




	// Now get the existing comments so that they can be displayed again
	$sql = "select comment_id , marketing_sections_comments.plan_id , commenter_id , comment , solution_part ,
	marketing_sections_comments.date , first_name , privacy from marketing_sections_comments
	left join users on marketing_sections_comments.commenter_id = users.user_id
	left join marketing_plans on
	marketing_sections_comments.plan_id = marketing_plans.marketing_plan_id
	where marketing_sections_comments.plan_id = ".$plan_id." and solution_part = ".$topic_id." order by comment_id asc";

	$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: add_fundraising_topic_comment_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		///$subject = 'Error while getting discussion comments add_marketing_topic_comment_mobile';
		//$contents = 'Hi, in add_marketing_topic_comment_mobile.php, while getting topic comments, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);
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

				 echo json_encode(array("result" => "ok", "data" => $rows));

//                 echo json_encode($rows);
		}
	}	// end of else
}
?>
