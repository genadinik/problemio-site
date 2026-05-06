<?php
include '../connect.php';

$sql = "select first_name , last_name , question_id , question , member_id , has_new_comments from questions
left join users on
questions.member_id = users.user_id
where privacy = 2 order by question_id desc";

$result = mysql_query($sql);

if(!$result)
{
	// Email me the error
	//$from = "from: get_questions_by_user_mobile_error@problemio.com";  // From: webmaster@example.com'
	//$to_email_address = 'alex.genadinik@gmail.com';
	//$subject = 'Error while getting users questions in mobile';
	//$contents = 'Hi, in get_questions_by_user_mobile.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();

	//mail($to_email_address, $subject, $contents, $from);

	$error = "database_error";
	echo $error;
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
		// Now make the error
		$error = "no_questions_by_user";
		echo $error;
	}
}

?>

