<?php
include '../connect.php';
include '../global.php';

// Get member_id from session
$member_id = $_SESSION['user_id'];

$problem_id = mysql_real_escape_string($_POST["problem_id"]);
$category = mysql_real_escape_string($_POST["term"]);

error_log ( ".......in get categories ajax, problem_id: ".$problem_id." and category: ".$category);

// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	error_log ( ".......error validating the problem in add_attempted_solution_ajax.php - no id");

	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $category ) || !isset ( $category ) )
{
	error_log ( ".......error validating the category in get_categories_ajax.php - no category");

	$error = "no_problem_comment";
	echo $error;	
}
//else
//if ( empty ( $member_id ) || !isset ( $member_id ) )
//{
//	error_log ( ".......error validating the solution in add_attempted_solution_ajax.php - no member id");

//	$error = "not_logged_in";
//	echo $error;
//}
else
{
		// Means there was no error. Now get categories 
		$select_categories = "select category_id, category_name from categories where category_name like '%$category%'";

        $category_result = mysql_query ( $select_categories );

        error_log ("SQL: ".$select_categories);

        if(!$category_result)
        {
            // Send me an email with the error:
            $from = "from: get_category_ajax_error@problemio.com";  // From: webmaster@example.com'
            $to_email_address = 'alex.genadinik@gmail.com';
            $error_subject = 'Error happened when getting categories';
            $contents = 'Error in get_categories_ajax.php - here is the sql: '.$select_categories.' and here is the error: '.mysql_error();

            mail($to_email_address, $error_subject, $contents, $from);	
         }
         else
         {
         	// Output the results by echoing them.
            if (mysql_num_rows($category_result) > 0 )
            {
                while($row = mysql_fetch_assoc($category_result))
                {
                    $category_id = $row['category_id'];
                    $category_name = $row['category_name'];        
                    
                    error_log ("category: ".$category_name);
                    
                    
                    
                    echo $category_name." , "; 	
                }
            }         	
         }
}

?>
