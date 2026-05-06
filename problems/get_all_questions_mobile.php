<?php
include '../connect.php';

$sql = "select question_id , member_id , question , date from questions order by question_id desc";
//  order by problem_id desc
$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_all_questions_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting all questions in mobile';
		//$contents = 'Hi, in get_all_questions_mobile.php, while getting questions, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "error_getting_questions";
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
			// No solutions for this problem, email me that this happened:
            //$from = "from: get_all_questions_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No questions found';
            //$contents = 'Hi, in get_all_questions_mobile.php, while getting questions, no records found with sql: '.$sql;

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_questions";
            echo $error;
		}
	}

?>

