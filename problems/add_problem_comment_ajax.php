<?php
include '../connect.php';
include '../global.php';
include("../utils/api/problems.php");
include("../utils/api/problem_follows.php");

$problem_comment = mysql_real_escape_string($_POST["problem_comment"]);
$problem_id = mysql_real_escape_string($_POST["problem_id"]);
$comment_id = mysql_real_escape_string($_POST["comment_id"]);
$comments_follow_checkbox = mysql_real_escape_string($_POST["comments_follow_checkbox"]);

// Get member_id from session
$member_id = $_SESSION['user_id'];

// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	//error_log ( ".......error validating the problem in add_problem_ajax - no id");

	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $problem_comment ) || !isset ( $problem_comment ) )
{
	//error_log ( ".......error validating the problem - no comment");

	$error = "no_problem_comment";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating member id in add_problem_comment_ajax - no member id");
	// How to return false

	$error = "not_logged_in";
	echo $error;
}
else
{
	$insert_problem_comment = "";
	if ( empty ( $comment_id ) || !isset ( $comment_id ) || $comment_id == "undefined" )
	{
         // Insert the problem into the database
         $insert_problem_comment = "insert into problem_comments ( user_id , problem_id , comment , comment_date) values ( ".$member_id." , ".$problem_id." , '".$problem_comment."' , NOW() ) ";
	}
	else
	{
		$insert_problem_comment = "update problem_comments set comment = '".$problem_comment."' where problem_comment_id = ".$comment_id;
	}

	$result = mysql_query ( $insert_problem_comment );

	if(!$result)
	{
		// Send me an email with the error:
		//$from = "from: add_problem_comment_ajax_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error happened when adding a problem comment';
		//$contents = 'Error in add_problem_comment_ajax.php - here is the sql: '.$insert_problem_comment.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);

		// Make an error message
        $error = "error_adding_comment";
        echo $error;
	}
	else
	{
        // Display the comments
        $problem_comments_result = getProblemComments ( $problem_id , $member_id );
        printProblemComments ( $problem_id , $member_id , $problem_comments_result );

	//***********
		// Means there was no error.  Email the people who follow this problem:
		$select_people_who_follow_problem = "select first_name, last_name , email , problem_follows.user_id , problem_title from problem_follows left join problems on
			problem_follows.problem_id = problems.problem_id
			left join users on problem_follows.user_id = users.user_id
		where problem_follows.problem_id = ".$problem_id;

        $followers_result = mysql_query ( $select_people_who_follow_problem );

        if(!$followers_result)
        {
            // Send me an email with the error:
            //$from = "from: add_problem_comment_ajax_error@problemio.com";  // From: webmaster@example.com'
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when getting people who follow a comment';
            //$contents = 'Error in add_problem_comment_ajax.php - here is the sql: '.$select_people_who_follow_problem.' and here is the error: '.mysql_error();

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
                    $error_subject = 'A new discussion comment was made on a problem you are following';
                    $contents = '
Hi '.$first_name.' '.$last_name.'

A new comment was made on this problem you are following:
'.$problem_title.'

Here is the comment:
'.$_POST["problem_comment"].'

Visit the problem page here:
http://www.problemio.com/problems/problem.php?problem_id='.$problem_id.'

and participate in the discussion.

Sincerely,
The Problemio Team';

					if ( $member_id != $follower_member_id )
					{
	                	mail($to_email_address, $error_subject, $contents, $from);
					}
                }       	// End of while
            }  // End of if to check if more than 0 results
       } // End of else

       if ( empty ( $comment_id ) && !isset ( $comment_id ) )
       {
             // Now process the checkboxes to follow problem and to follow just the solution
             if ( $comments_follow_checkbox == "on" )
             {
                      setProblemFollow ( $member_id , $problem_id );
             }
             else
             {
                      deleteProblemFollow ( $member_id , $problem_id );
             }
       }
	} // End of outer else
}

?>
