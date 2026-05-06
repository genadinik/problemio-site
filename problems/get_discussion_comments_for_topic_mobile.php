<?php
include '../connect.php';

$problem_id = mysql_real_escape_string($_REQUEST['problem_id']);
$topic_id = mysql_real_escape_string($_REQUEST['solution_section']);

if ( empty ( $topic_id ) || !isset ( $topic_id ) )
{
	$error = "no_topic_id";
	echo $error;
}
else
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	$error = "no_problem_id";
	echo $error;
}
else
{
	$sql = "select comment_id , suggested_solution_comments.problem_id , suggested_solution_id , commenter_id , comment , solution_part , suggested_solution_comments.date , first_name , last_name , is_private from suggested_solution_comments
	left join users on
	suggested_solution_comments.commenter_id = users.user_id
	left join problems on
	suggested_solution_comments.problem_id = problems.problem_id
	where suggested_solution_comments.problem_id = ".$problem_id." and solution_part = ".$topic_id." order by comment_id asc";

$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_discussion_comments_for_topic_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting discussion comments in mobile';
		//$contents = 'Hi, in get_discussion_comments_for_topic_mobile.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();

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
