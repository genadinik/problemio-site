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
//$suggested_solution_id = mysql_real_escape_string($_POST["suggested_solution_id"]);


$problem_follow = mysql_real_escape_string($_POST["problem_follow"]);
//***$solution_follow = mysql_real_escape_string($_POST["solution_follow"]);

error_log ( ".......in add suggested solution, problem_id: ".$problem_id." and solution: ".$solution." and solution name: ".$solution_name);

// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	error_log ( ".......error validating the problem in add_suggested_solution_ajax.php - no id");
	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $solution ) || !isset ( $solution ) )
{	
	error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no solution");

	$error = "no_problem_comment";
	echo $error;	
}
else
if ( empty ( $solution_name ) || !isset ( $solution_name ) )
{	
	error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no solution name");

	$error = "no_solution_name";
	echo $error;	
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	error_log ( ".......error validating the solution in add_suggested_solution_ajax.php - no member id");

	$error = "not_logged_in";
	echo $error;
}
else
{
	// Insert the problem into the database
	$insert_suggestion_solution = "insert into suggested_solutions ( suggester_id , problem_id , solution , solution_date , solution_name) values ( ".$member_id." , ".$problem_id." , '".$solution."' , NOW() , '".$solution_name."' ) ";

	$result = mysql_query ( $insert_suggestion_solution );
	
	//$new_solution_id = mysql_insert_id();
	
	if(!$result)
	{	
		// Send me an email with the error:
		$from = "from: add_suggested_solution_ajax_error@problemio.com";  // From: webmaster@example.com
		$to_email_address = 'alex.genadinik@gmail.com';
		$error_subject = 'Error happened when adding a suggestion solution';
		$contents = 'Error in add_suggested_solution_ajax.php - here is the sql: '.$insert_suggestion_solution.' and here is the error: '.mysql_error();

		mail($to_email_address, $error_subject, $contents, $from);
		
		// Make an error message
        $error = "error_adding_solution";
        echo $error;		
	}
	else
	{	
        //$suggested_solutions_result = mysql_query ( $get_suggested_solutions );
        $suggested_solutions_result = getSuggestedSolutionsForProblem ( $problem_id ); 
        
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
        	
        	// Now email people who follow this problem.
        	$select_people_who_follow_problem = "select first_name, last_name , email , problem_follows.user_id , problem_title from problem_follows left join problems on
			problem_follows.problem_id = problems.problem_id 
			left join users on problem_follows.user_id = users.user_id 
		where problem_follows.problem_id = ".$problem_id;		
		
        	$followers_result = mysql_query ( $select_people_who_follow_problem );

            if(!$followers_result)
            {
                // Send me an email with the error:
                $from = "from: add_suggested_solution_ajax_error@problemio.com";  // From: webmaster@example.com'
                $to_email_address = 'alex.genadinik@gmail.com';
                $error_subject = 'Error happened when getting people who follow a problem';
                $contents = 'Error in add_suggested_solution_ajax.php - here is the sql: '.$select_people_who_follow_problem.' and here is the error: '.mysql_error();

                mail($to_email_address, $error_subject, $contents, $from);	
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
                        $error_subject = 'New suggested solution was made on a problem you are following';
                        $contents = '
Hi '.$first_name.' '.$last_name.'                    
                    
A new suggested solution has been made for a problem you are following:
'.$problem_title.' 

Here is the suggested solution:
'.$_POST["solution"].'

Visit the problem page here:
http://www.problemio.com/problems/problem.php?problem_id='.$problem_id.'

See how you like the suggested solution.

Sincerely,
The Problemio Team';

						if ( $member_id != $follower_member_id )
						{
                        	mail($to_email_address, $error_subject, $contents, $from);	
						}
                    }       	// End of the current while
                } // End of else for being more than 0 results
            }  // End of if to check if there was an error     	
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
