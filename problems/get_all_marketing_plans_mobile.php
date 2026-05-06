<?php
include '../connect.php';

$member_id = mysql_real_escape_string($_REQUEST['user_id']);

if ( $member_id != "1" )
{

}
else
{
	$select_member_problems = "select marketing_plan_id , name , date , platform from marketing_plans where privacy = 0 order by date_updated desc , marketing_plan_id desc limit 200";

	$result = mysql_query($select_member_problems);

	if(!$result)
	{
		// Email me the error
		//$from = "from: admin_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error getting all marketing plans';
		//$contents = 'Hi, in get_all_marketing_plans_mobile.php, did this sql: '.$select_member_problems.' and got this is the error: '.mysql_error();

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
            //$from = "from: admin_marketing_plans_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$subject = 'No marketing plans found';
            //$contents = 'Hi, in get_all_problems_mobile.php, while getting problems, no problems.';

            //mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_problems";
            echo $error;
		}
	}
}
?>

