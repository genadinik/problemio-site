<?php
include '../connect.php';
include '../global.php';

$problem_id = mysql_real_escape_string($_POST["problem_id"]);
$comment = $_POST["comment"];

// Get member_id from session
$member_id = $_SESSION['user_id'];

if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	//error_log ( ".......error validating the problem in email_problem_follwers - no id");
	$error = "no_problem_id";
	echo $error;
}
else
{
	$get_problem_follwers = "select users.user_id , problem_follows.problem_id , first_name, last_name , email , problem_title from problem_follows
	left join problems on
			problem_follows.problem_id = problems.problem_id
	left join users on
		problem_follows.user_id = users.user_id
	where problem_follows.problem_id = ".$problem_id;

	$followers_result = mysql_query ( $get_problem_follwers );

	if(!$followers_result)
	{
                // Send me an email with the error:
                //$from = "from: email_problem_followers_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when getting people who follow a problem';
                //$contents = 'Error in email_problem_followers.php - here is the sql: '.$get_problem_follwers.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
		// No error, lets loop through results.
		if (mysql_num_rows($followers_result) > 0 )
		{
			while($row = mysql_fetch_assoc($followers_result))
			{
                        $follower_member_id = $row['user_id'];
                        $first_name = $row['first_name'];
                        $last_name = $row['last_name'];
                        $email = $row['email'];
                        $problem_title = $row['problem_title'];

                        // Now send the email
                        $from = "from: Problemio@problemio.com";  // From: webmaster@example.com'
                        $to_email_address = $email;
                        $error_subject = 'A new suggestion for a solution is posted on a problem you are following';
                        $contents = '
Hi '.$first_name.' '.$last_name.'

A problem which you are following has been updated with a suggested solution.  Here is the problem title:
'.$problem_title.'

Visit the problem page here:
http://www.problemio.com/problems/problem.php?problem_id='.$problem_id.'

and participate in the discussion.

Here is the suggested solution:
'.$comment.'

Sincerely,
The Probmelio Team.';

						if ( $member_id != $follower_member_id )
						{
                        	mail($to_email_address, $error_subject, $contents, $from);
						}
			} // End of the while loop
		} // End of the if statement for checking results
	} // End of the else for checking if there was error querying
}

?>
