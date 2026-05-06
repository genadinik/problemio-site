<?php
include '../connect.php';

$select_mnumber_of_problems = "select count(*) as problems from problems";

$result = mysql_query($select_mnumber_of_problems);

	if(!$result)
	{
		// Email me the error
		//$from = "from: count_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while counting problems in mobile';
		//$contents = 'Hi, in count_problems_mobile.php, while getting all problems for user, did this sql: '.$select_mnumber_of_problems.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

            $error = "error";
            echo $error;
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
                while($row = mysql_fetch_assoc($result))
                {
                    $num_business = $row['problems'];

                    echo $num_business;
                }
		}
		else
		{
			// First email me that this happened:
            //$from = "from: count_problems_mobile_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No problems found';
            //$contents = 'Hi, in number_of_problems_mobile.php, while getting problems, no problems.';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "error";
            echo $error;
		}
	}


?>