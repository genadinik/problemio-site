<?php
include '../connect.php';


	$select_member_problems = "select problem_id , problem_title , is_private from problems where is_private = 0 order by date_updated desc , problem_id desc limit 200";


	$result = mysql_query($select_member_problems);

	if(!$result)
	{
		// Email me the error
		//$from = "from: get_all_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting all problems in mobile';
		//$contents = 'Hi, in get_all_problems_mobile.php, while getting all problems for user, did this sql: '.$select_member_problems.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

            $error = "all_problems_db_error";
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
            //$from = "from: get_all_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No problems found';
            //$contents = 'Hi, in get_all_problems_mobile.php, while getting problems, no problems.';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_problems";
            echo $error;
		}
	}

?>

