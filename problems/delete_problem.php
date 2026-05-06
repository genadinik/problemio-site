<?php
include '../connect.php';

//start the session
session_start();

$problem_id = mysql_real_escape_string($_GET["problem_id"]);

//echo "signed in: ".$_SESSION['signed_in'];
//echo "user id: ".$_SESSION['user_id'];

// Have to make sure this is an admin.
if ( $_SESSION['signed_in'] && $_SESSION['user_id'] == 1  )
{
   // Validate the call
   if ( empty ( $problem_id ) || !isset ( $problem_id ) )
   {
       //error_log ( ".......error validating problem id");
   }
   else
   {
       // Insert the problem into the database
       $delete_problem = "delete from problems where problem_id = ".$problem_id;

       $result = mysql_query ( $delete_problem );

       if(!$result)
       {
           // Send me an email with the error:
           //$from = "from: delete_problem_ajax_error@comehike.com";  // From: webmaster@example.com'
           //$to_email_address = 'alex.genadinik@gmail.com';
           //$error_subject = 'Error happened when delete a problem';
           //$contents = 'Error in delete_problem.php - here is the sql: '.$delete_problem.' and here is the error: '.mysql_error();

           //mail($to_email_address, $error_subject, $contents, $from);
       }
       else
       {
           // deleted - good :) - so redirect back to the home page.
           header( 'Location: http://www.problemio.com' );

       }
   }
}
else
{
	echo 'You are not an administrator and can not delete the item';
}
?>
