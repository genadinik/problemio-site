<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$comment = mysql_real_escape_string($_REQUEST['comment']);
$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);
$orig_comment = $_REQUEST['comment'];

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $plan_id ) || !isset ( $plan_id ) )
{
	$error = "no_plan_id";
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
	$sql = "insert into marketing_plan_comments ( member_id , comment , plan_id , date , guid ) values
	( ".$member_id." ,'".$comment."' , ".$plan_id." , NOW() , '".$md5c."' ) ";

	$result = mysql_query ( $sql );

	$new_question_id = mysql_insert_id();

	if(!$result)
	{
		$error_message = mysql_error( );

        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
            // Send me an email with the error:
            //$from = "from: add_marketing_plan_comment_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error  adding marketing plan comment';
            //$contents = 'Error in add_marketing_plan_comment.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_adding_plan_comment";
            echo $error;
        }
        else
        {
            // Send me an email with the error:
            //$from = "from: add_marketing_plan_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error adding a DUPLICATE q comment';
            //$contents = 'Error in add_question_comment_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

                 	// string needle found in haystack
            //$error = "error_duplicate_plan_comment";
            //echo $error;
        }
	}
	else
	{
		// Query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name , comment_id from marketing_plan_comments
		left join users on
		marketing_plan_comments.member_id = users.user_id where plan_id = ".$plan_id." order by comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

		$new_question_id = mysql_insert_id();

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_marketing_plan_comment_mobile_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened marketing plan comments';
            //$contents = 'Error in add_marketing_plan_comment_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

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
                //$from = "from: get_all_question_comments_mobile_info@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No question comments found';
                //$contents = 'Hi, in add_question_comment_mobile.php, while getting question comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_marketing_plan_comments";
                echo $error;
            }
        }

        // Now email people who participated in this question and email them
        $get_question_members = "select user_id , first_name , name , email
         from marketing_plans
         left join users on
         marketing_plans.member_id = users.user_id
         where marketing_plan_id = ".$plan_id;

		$result = mysql_query ( $get_question_members );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: add_marketing_plan_comment_error@problemio.com";  // From: webmaster@example.com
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
                    $question = $row['question'];
                    $first_name = $row['first_name'];
                    $email = $row['email'];
                    $asker_id = $row['user_id'];
                    $device_id = $row['device_id'];


                    // Email only if the commenter is not the person who originally posted the question.

                        $from = "from: MarketingPlanApp@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = 'alex.genadinik@gmail.com';
                        $subject = 'Your marketing plan comment was made on the Business Coach app';
                        $contents = 'Dear '.$first_name.',

There was an reply to your question:
'.$plan_id.'

Here is the reply:
'.$orig_comment;

					mail( 'alex.genadinik@gmail.com', $subject, $contents, $from);
                }
        	}
        }
	}
}
?>