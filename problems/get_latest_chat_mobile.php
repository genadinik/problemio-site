<?php
include '../connect.php';


//	$hike_title = $row['hike_title'];
//	$day = $row['DAYOFMONTH(hike_date)'];
//	$day_name = $row['DAYNAME(hike_date)'];
//	$year = $row['YEAR(hike_date)'];
//	$month = $row['MONTH(hike_date)'];

// DAYOFMONTH(hike_date) , DAYNAME(hike_date) , YEAR(hike_date) , MONTH(hike_date) , DAYOFMONTH(end_date) , DAYNAME(end_date) , YEAR(end_date) , MONTH(end_date)

	$select_chat_comments = "select comment_id , member_id , comment , first_name , DAYOFMONTH(date) , DAYNAME(date) , YEAR(date) , MONTH(date) , MONTHNAME(date) from chat_comments
	left join users on
	chat_comments.member_id = users.user_id
	order by comment_id desc limit 200";


	$result = mysql_query($select_chat_comments);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_latest_chat_comments_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting chat comments  in mobile';
		//$contents = 'Hi, in get_latest_chat_mobile.php, while getting chat comments, did this sql: '.$select_chat_comments.' and got this error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

        $error = "get_chat_db_error";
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
			// First email me that this happened:
            //$from = "from: get_chat_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No chat comments found';
            //$contents = 'Hi, in get_latest_chat_mobile.php, while getting problems, no problems.';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_chat";
            echo $error;
		}
	}

?>

