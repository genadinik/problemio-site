<?php
include '../connect.php';
include '../global.php';
include '../utils/api/suggested_solutions.php';
include '../utils/api/problem_follows.php';
include '../utils/api/solution_follows.php';

// Get member_id from session
$member_id = $_SESSION['user_id'];

$problem_id = mysql_real_escape_string($_POST["problem_id"]);
$solution = mysql_real_escape_string($_POST["solution"]);
$solution_name = mysql_real_escape_string($_POST["name"]);
$suggested_solution_id = mysql_real_escape_string($_POST["suggested_solution_id"]);

$problem_follow = mysql_real_escape_string($_POST["problem_follow"]);
//***$solution_follow = mysql_real_escape_string($_POST["solution_follow"]);


// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	//error_log ( ".......error validating the problem in add_suggested_solution_ajax.php - no id");
	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $solution ) || !isset ( $solution ) )
{
	//error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no solution");

	$error = "no_problem_comment";
	echo $error;
}
else
if ( empty ( $solution_name ) || !isset ( $solution_name ) )
{
	//error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no solution name");

	$error = "no_solution_name";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no member id");

	$error = "not_logged_in";
	echo $error;
}
else
{
	// If the solution id already exists, it means we are just updating the record in the db.
	$insert_suggestion_solution = "update suggested_solutions set solution = '".$solution."' , solution_name = '".$solution_name."' where suggested_solution_id = ".$suggested_solution_id;

	$result = mysql_query ( $insert_suggestion_solution );

	//$new_solution_id = mysql_insert_id();

	if(!$result)
	{
		// Send me an email with the error:
		//$from = "from: add_suggested_solution_ajax_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error happened when adding a suggestion solution';
		//$contents = 'Error in add_suggested_solution_ajax.php - here is the sql: '.$insert_suggestion_solution.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);

		// Make an error message
        $error = "error_adding_solution";
        echo $error;
	}
	else
	{
        //$suggested_solutions_result = mysql_query ( $get_suggested_solutions );
        $suggested_solutions_result = getSuggestedSolutionsForProblem ( $problem_id ); // TODO - here is inconsistency!!!!!!!!!!!!!!

        if(!$suggested_solutions_result)
        {
            // Send me an email with the error:
//            $from = "from: problem_error@comehike.com";  // From: webmaster@example.com'
//            $to_email_address = 'alex.genadinik@gmail.com';
//            $error_subject = 'Error happened when getting suggested solutions';
//            $contents = 'Error in add_suggested_solution_ajax.php - here is the sql: '.$get_suggested_solutions.' and here is the error: '.mysql_error();

//            mail($to_email_address, $error_subject, $contents, $from);
        }
        else
        {
        	printSuggestedSolutions ( $suggested_solutions_result , $member_id );
        }		// End of else

        // So far we are only setting this when the user first inserting the item
        if ( !empty ( $suggested_solution_id ) && isset ( $suggested_solution_id ) && $suggested_solution_id != 'undefined')
        {
        	// Now process the checkboxes to follow problem and to follow just the solution
        	if ( $problem_follow == "on" )
        	{
        		setProblemFollow ( $member_id , $problem_id );
        	}
        	else
        	{
        		deleteProblemFollow ( $member_id , $problem_id );
        	}

        	// Then insert into solution_follows
        	//if ( $solution_follow == "on" )
        	//{
        	//	setSolutionFollows ( $member_id , $new_solution_id );
        	//}
        }
	} // End of outer else for no error inserting the suggested solution.



} // End of else for parameter validation
?>

