<?php
include '../connect.php';
include '../global.php';
include '../utils/api/categories.php';

// Get member_id from session
$member_id = $_SESSION['user_id'];

$problem_name = mysql_real_escape_string($_POST["problem_name"]);
$problem_description = mysql_real_escape_string($_POST["problem_description"]);
//$categories = mysql_real_escape_string($_POST["log"]);
$follow_checkbox = mysql_real_escape_string($_POST["follow_checkbox"]);
$cat_ids = mysql_real_escape_string($_POST["cat_ids"]);

error_log ("Problem: ".$problem_description." and follow checkbox: ".$follow_checkbox);

// Validate the call
if ( empty ( $problem_name ) || !isset ( $problem_name ) )
{
//	error_log ( ".......error validating the problem in add_problem_ajax.php - no name");

	$error = "no_problem_name";
	echo $error;
}
else
if ( empty ( $problem_description ) || !isset ( $problem_description ) )
{
//	error_log ( ".......error validating the solution in add_problem_ajax.php - no description");

	$error = "no_problem_description";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
//	error_log ( ".......error validating the solution in add_problem_ajax.php - no member id");

	$error = "not_logged_in";
	echo $error;
}
else
if ( empty ( $cat_ids ) || !isset ( $cat_ids ) )
{
//	error_log ( ".......error validating the category in add_problem_ajax.php - no category");

	$error = "no_categories";
	echo $error;
}
else
{
	$new_description = str_replace  ( "<br />" , " " , $problem_description);

	// Insert the problem into the database
	$insert_problem = "insert into problems ( creator_member_id , problem_title , problem_description , problem_date , views) values ( ".$member_id." , '".$problem_name."' , '".$problem_description."' , NOW() , 0) ";

	$result = mysql_query ( $insert_problem );

	$new_problem_id = mysql_insert_id();

	if(!$result)
	{
        $pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
            // Send me an email with the error:
            //$from = "from: add_problem_ajax_error@problemio.com";  // From: webmaster@example.com
            //$to_email_address = 'alex.genadinik@gmail.com';
            //$error_subject = 'Error happened when adding a problem';
            //$contents = 'Error in add_problem_ajax.php - here is the sql: '.$insert_problem.' and here is the error: '.mysql_error();

            //mail($to_email_address, $error_subject, $contents, $from);

            // Make an error message
            $error = "error_adding_attempted_solution";
            echo $error;
        }
        else
        {
                 	// string needle found in haystack
            $error = "error_duplicate_problem";
            echo $error;
        }
	}
	else
	{
		// Problem was added, get the problem id
		if ( $follow_checkbox == "on" )
		{
			// Insert the currently logged in member into the problem_follows
            $insert_problem_followers = "insert into problem_follows ( user_id , problem_id) values ( ".$member_id." , ".$new_problem_id.")";

            $result = mysql_query ( $insert_problem_followers );

            if(!$result)
            {
                    // Send me an email with the error:
                    //$from = "from: add_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
                    //$to_email_address = 'alex.genadinik@gmail.com';
                    //$error_subject = 'Error happened when adding follow in the 1st follow insert';
                    //$contents = 'Error 1 in add_problem_ajax.php - here is the sql: '.$insert_problem_followers.' and here is the error: '.mysql_error();

                    //mail($to_email_address, $error_subject, $contents, $from);
            }
		}

		$insert_problem_followers = "insert into problem_follows ( user_id , problem_id) values ( 1 , ".$new_problem_id.")";

		$result = mysql_query ( $insert_problem_followers );

		if(!$result)
		{
                // Send me an email with the error:
                //$from = "from: add_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when adding follow in the 1st follow insert';
                //$contents = 'Error in add_problem_ajax.php - here is the sql: '.$insert_problem_followers.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
		}

		// Now email us both
		$from = "from: New.Problem@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com'; //  , kshansky@gmail.com
		$error_subject = 'A new problem was added';
		$contents = 'Someone added a new problem.  Here is the url:

http://www.problemio.com/problems/problem.php?problem_id='.$new_problem_id;

		mail($to_email_address, $error_subject, $contents, $from);

		///////////////////////
		// Now add the categories for this problem.
		///////////////////////

        // Process the categories
        //$catarray = explode("," , $categories);
        $cat_id_array = explode("," , $cat_ids);

        for($i = 0; $i < count($cat_id_array); $i++)
        {
            // Insert them one by one into the problem_categories table.
            $curr_id = $cat_id_array[$i];
            $curr_id = trim($curr_id);

            if ( !empty ( $curr_id ) && is_numeric ( $curr_id ) && isset ( $curr_id ) )
            {
               // Now insert into the problem_categories table
               setProblemCategory ( $new_problem_id , $curr_id , $member_id);
            }
        }

//        for($i = 0; $i < count($catarray); $i++)
 //       {
//            error_log ( "Piece $i = $catarray[$i] " );

//            $cat = $catarray[$i];
            // With every category name, i put in db: problem, category it

//            $get_category = "select category_name , category_id from categories where category_name = '".$cat."'";

//            $category_result = mysql_query ( $get_category );

//            if(!$category_result)
//            {
                // Send me an email with the error:
//                $from = "from: add_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
//                $to_email_address = 'alex.genadinik@gmail.com';
//                $error_subject = 'Error happened when getting categories';
//                $contents = 'Error in get_categories_ajax.php - here is the sql: '.$get_category.' and here is the error: '.mysql_error();

//                mail($to_email_address, $error_subject, $contents, $from);
//             }
//             else
//             {
                   // If this category already exists
//                   if (mysql_num_rows($category_result) > 0 )
//                   {
//                           while($row = mysql_fetch_assoc($category_result))
//                           {
//                               $category_id = $row['category_id'];
//                               $category_name = $row['category_name'];
//                           }

                           // Now insert into the problem_categories table
//                           setProblemCategory ( $new_problem_id , $category_id  , $member_id);
//                   }
//                   else
//                   {
                        // This means that there is no category, so add it to the category list
//                        $add_category = "insert into categories ( category_name , creator_id , category_date ) values ( '".$cat."' , ".$member_id." , NOW() )";

//                        $add_category_result = mysql_query ( $add_category );

                        // Then get the new id of the category
//                        $new_category_id = mysql_insert_id();

                        // Now insert into the problem_categories table
//                        setProblemCategory ( $new_problem_id , $new_category_id , $member_id);
//                   }  // Closing else
//             }     // Closing outer else
//        } // End of while loop for categories

		echo $new_problem_id;
	}
}

?>
