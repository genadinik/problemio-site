<?php
include '../connect.php';

$plan_id = mysql_real_escape_string($_REQUEST['plan_id']);
$topic_id = mysql_real_escape_string($_REQUEST['section']);

if ( empty ( $topic_id ) || !isset ( $topic_id ) )
{
	$error = "no_topic_id";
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

	$sql = "select comment_id , fundraising_sections_comments.plan_id  , commenter_id , comment , solution_part , fundraising_sections_comments.date , first_name , privacy from fundraising_sections_comments
	left join users on
	fundraising_sections_comments.commenter_id = users.user_id
	left join fundraising_plans on
	fundraising_sections_comments.plan_id = fundraising_plans.plan_id
	where fundraising_sections_comments.plan_id = ".$plan_id." and solution_part = ".$topic_id." order by comment_id asc";

	$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_fundraising_discussion_comments__error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting fundraising discussion comments';
		//$contents = 'Hi, in get_fundraising_discussion_comments.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();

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

                 echo json_encode($rows);
		}
	}
}

?>
