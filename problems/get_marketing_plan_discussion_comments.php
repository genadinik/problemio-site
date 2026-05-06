<?php
include '../connect.php';

$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);
$topic_id = mysql_real_escape_string($_REQUEST['section']);

if ( empty ( $topic_id ) || !isset ( $topic_id ) )
{
	$post_data = array('error' => "no_topic_id");

	echo json_encode($post_data);

//	$error = "no_topic_id";
//	echo $error;
}
else
if ( empty ( $plan_id ) || !isset ( $plan_id ) )
{
//	$error = "no_plan_id";
//	echo $error;

	$post_data = array('error' => "no_plan_id");

	echo json_encode($post_data);
}
else
{

	$sql = "select comment_id , marketing_sections_comments.plan_id , commenter_id , comment , solution_part , first_name from marketing_sections_comments
	left join users on
	marketing_sections_comments.commenter_id = users.user_id
	where marketing_sections_comments.plan_id = ".$plan_id." and solution_part = ".$topic_id." order by comment_id asc";

// 	left join marketing_plans on
//	marketing_sections_comments.plan_id = marketing_plans.marketing_plan_id

	$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
// 		$from = "from: get_marketing_discussion_comments__error@problemio.com";  // From: webmaster@example.com'
// 		$to_email_address = 'alex.genadinik@gmail.com';
// 		$subject = 'Test 2';
// 		$contents = 'Hi, in get_marketing_discussion_comments.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();
// 
// 		mail($to_email_address, $subject, $contents, $from);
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
		else
		{

		}
	}
}
?>