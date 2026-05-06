<?php
include '../connect.php';
include '../global.php';
include '../utils/api/categories.php';

$problem_name = mysql_real_escape_string($_POST["problem_name"]);
$problem_description = mysql_real_escape_string($_POST["problem_description"]);
$problem_id = mysql_real_escape_string($_POST["problem_id"]);
//$categories = mysql_real_escape_string($_POST["log"]);
$cat_ids = mysql_real_escape_string($_POST["cat_ids"]);

// Get member_id from session
$member_id = $_SESSION['user_id'];

// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	//error_log ( ".......error: validating the problem - no id");

	$error = "no_problem_id";
	echo $error;
}
else
if ( empty ( $problem_name ) || !isset ( $problem_name ) || empty ( $problem_description ) || !isset ($problem_description) )
{
	//error_log ( ".......error: validating the problem - no name or description");

	$error = "no_problem_name";
	echo $error;
}
else
if ( empty ( $cat_ids ) || !isset ( $cat_ids ) )
{
	//error_log ( ".......error: in edit_problem_ajax - no categories");

	$error = "no_categories";
	echo $error;
}
else
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	//error_log ( ".......error: edit_problem_ajax - no member id");

	$error = "not_logged_in";
	echo $error;
}
else
{
	// Massage the description to get rid of various styling that the rich text adds in there.
	$new_description = str_replace  ( "<br />" , " " , $problem_description);

	// Insert the problem into the database
	$update_problem = 'update problems set problem_title = "'.$problem_name.'" , problem_description = "'.$new_description.'" , date_updated = NOW() where problem_id = '.$problem_id;

	$result = mysql_query ( $update_problem );

	if(!$result)
	{
		// Send me an email with the error:
		//$from = "from: edit_problem_ajax_error@comehike.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error happened when editing a problem';
		//$contents = 'Error in edit_problem_ajax.php - here is the sql: '.$update_problem.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
		// 1) Have to email me that a problem has been edited

		//$from = "from: edit_problem_success@comehike.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Someone edited a problem';
		//$contents = 'Error in edit_problem_ajax.php - here is the problem_id: '.$problem_id.' and here is the description: '.$new_description.' and title: '.$problem_name.' and categories: '.$categories;

		//mail($to_email_address, $error_subject, $contents, $from);
	}

	// 2) Now have to set the categories

	// This is coming from the form in the edit_problem page
	//$catarray = explode("," , $categories);
	$cat_id_array = explode("," , $cat_ids);

	// If catarray is 1 or more, delete current problem-categories ....?????????
	//$delete_problem_categories = "delete from problem_categories where problem_id = ".$problem_id;

	//$delete_category_result = mysql_query ( $delete_problem_categories );

	//if(!$delete_category_result)
	//{
                // Send me an email with the error:
                //$from = "from: edit_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
                //$to_email_address = 'alex.genadinik@gmail.com';
                //$error_subject = 'Error happened when deleting categories';
                //$contents = 'Error in edit_problem_ajax.php - here is the sql: '.$delete_problem_categories.' and here is the error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
	//}

	/////////////////////////// End of deleting current categories

	for($i = 0; $i < count($cat_id_array); $i++)
	{
		// Insert them one by one into the problem_categories table.
		$curr_id = $cat_id_array[$i];
		$curr_id = trim($curr_id);

		if ( !empty ( $curr_id ) && is_numeric ( $curr_id ) && isset ( $curr_id ) )
		{
           // Now insert into the problem_categories table
           setProblemCategory ( $problem_id , $curr_id , $member_id);
		}
	}

//	for($i = 0; $i < count($catarray); $i++)
//	{
//            error_log ( "Piece $i = $catarray[$i] " );

//            $cat = $catarray[$i];
//            $cat = trim($cat);

            // With every category name, i put in db: problem, category it

//            $get_category = "select category_name , category_id from categories where category_name = '".$cat."'";

//            $category_result = mysql_query ( $get_category );

//            if(!$category_result)
//            {
                // Send me an email with the error:
//                $from = "from: edit_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
//                $to_email_address = 'alex.genadinik@gmail.com';
//                $error_subject = 'Error happened when getting categories';
//                $contents = 'Error in edit_problem_ajax.php - here is the sql: '.$get_category.' and here is the error: '.mysql_error();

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
                           // **********
                           // Need to drop all the problem-category upon entering this thing....******
//                           setProblemCategory ( $problem_id , $category_id  , $member_id);
//                   }
//                   else
//                   {
                        // This means that there is no category, so add it to the category list
//                        $add_category = "insert into categories ( category_name , creator_id , category_date ) values ( '".$cat."' , ".$member_id." , NOW() )";

//                        $add_category_result = mysql_query ( $add_category );

                        // Need to email myself in case of error
//                        if(!$add_category_result)
//                        {
//                             $error_message = mysql_error();

//                             $pos = strpos ( $error_message ,  'Duplicate entry' );

//                             if($pos === false)
//                             {
                                  // Send me an email with the error:
//                                  $from = "from: edit_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
//                                  $to_email_address = 'alex.genadinik@gmail.com';
//                                  $error_subject = 'Error happened when editing problem';
//                                  $contents = 'Error in edit_problem_ajax.php - here is the sql: '.$add_category.' and here is the error: '.mysql_error();

//                                  mail($to_email_address, $error_subject, $contents, $from);
//                             }
//                             else
//                             {
                                  // Send me an email with the error:
//                                  $from = "from: edit_problem_ajax_error@problemio.com";  // From: webmaster@example.com'
//                                  $to_email_address = 'alex.genadinik@gmail.com';
//                                  $error_subject = 'Error happened when editing problem';
//                                  $contents = 'Error in edit_problem_ajax.php - here is the sql: '.$add_category.' and here is the error: '.mysql_error();

//                                  mail($to_email_address, $error_subject, $contents, $from);
//                             }
//                         }
//                         else
//                         {
                             // Then get the new id of the category
//                             $new_category_id = mysql_insert_id();
//                         }

                        // Now insert into the problem_categories table
//                        setProblemCategory ( $problem_id , $new_category_id , $member_id);
//                   }  // Closing else
//             }     // Closing outer else
//        } // End of while loop for categories




	// Now get the problems to display
	//$select_problems = "select creator_member_id , problem_title , problem_description , problem_date from problems where problem_id = ".$problem_id;

	//$result = mysql_query($select_problems);

	//if(!$result)
	//{
		// Email me the error
	//	$from = "from: get_problem@problemio.com";  // From: webmaster@example.com'
	//	$to_email_address = 'alex.genadinik@gmail.com';
	//	$subject = 'Error while getting problem in edit_problem!';
	//	$contents = 'Hi, in edit_problem.php, while getting problem did this sql: '.$select_problems.' and got this is the error: '.mysql_error();

	//	mail($to_email_address, $subject, $contents, $from);
	//}
	//else
	//{
		//$rows = array();
		//while($r = mysql_fetch_assoc($result))
		//{
		//	$rows[] = $r;
		//}

		//echo json_encode($rows);
	//}

	echo $problem_id;
}
?>
