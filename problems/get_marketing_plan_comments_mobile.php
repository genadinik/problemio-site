<?php
include '../connect.php';

$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);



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
{
		// Now query for the new list of comments and return them as JSON.
		$get_question_comments_sql = "select users.user_id , comment , first_name ,
		comment_id from marketing_plan_comments
		left join users on
		marketing_plan_comments.member_id = users.user_id where plan_id = ".$plan_id." order by comment_id desc" ;

		$result = mysql_query ( $get_question_comments_sql );

        if(!$result)
        {
            // Send me an email with the error:
            //$from = "from: get_marketing_plan_comments_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error getting marketing plan comments';
            //$contents = 'Error in get_marketing_plan_comments_mobile.php - here is the sql: '.$get_question_comments_sql.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_getting_plan_comments";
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
                //$from = "from: get_question_comments_mobile_info@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$subject = 'No question comments';
                //$contents = 'Hi, in add_question_comment_mobile.php, while getting question comments, no records found with sql: '.$get_question_comments_sql;

                //mail($to_email_address, $subject, $contents, $from);

                // Now make the error
                $error = "no_plan_comments";
                echo $error;
            }
        }
}
?>