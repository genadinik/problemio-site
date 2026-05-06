<?php
include '../connect.php';

$select_member_plans = "select discussion_id , discussion , author_id , DAYOFMONTH(date) , DAYNAME(date) , YEAR(date) , MONTH(date) , MONTHNAME(date) from discussions order by discussion_id desc limit 100 ";

$result = mysql_query($select_member_plans);

if(!$result)
{
	// Email me the error
	//$from = "from: get_latest_discussions_error@problemio.com";  // From: webmaster@example.com'
	//$to_email_address = 'alex.genadinik@gmail.com';
	//$subject = 'Error while getting discussions';
	//$contents = 'Hi, in get_latest_discussions.php, while getting all plan for user, did this sql: '.$select_member_plans.' and got this is the error: '.mysql_error()." with user_id login: ".$member_id;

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
	else
	{
		$post_data = array('error' => "no_plans_for_user");

		echo json_encode($post_data);
	}
}
?>