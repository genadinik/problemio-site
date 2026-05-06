<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$question = mysql_real_escape_string($_REQUEST['question']);
$platform = mysql_real_escape_string($_REQUEST['platform']);
$email = mysql_real_escape_string($_REQUEST['email']);
$name = mysql_real_escape_string($_REQUEST['name']);
$privacy = mysql_real_escape_string($_REQUEST['privacy']);

if ( empty ( $privacy ) || !isset ( $privacy ) )
{
	$privacy = "1";
}


// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) )
{
	$error = "no_member_id";
	echo $error;
}
else
if ( empty ( $question ) || !isset ( $question ) )
{
	$error = "no_question";
	echo $error;
}
else
{
	// Thinking...if gets here and the email they gave already exists, and its not this user.  I can not change the email.
	// I have to return and say its an email that has been used.

	$select_if_person_exists = 'select user_id from users where email = "'.$email.'"';

	$check_result = mysql_query ( $select_if_person_exists );
	if(!$check_result)
	{
		//$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error getting user by email';
		//$contents = 'Error in add_question_mobile.php - here is the sql: '.$select_if_person_exists.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
       // Check if there is more than 0 matches for this email.
       if (mysql_num_rows($check_result) > 0 )
       {
            // That means the email is already in the database. So just check if the current user id
            // is same as the user_id that is already being used by this email.

            // If its same, everything is ok, if it is not same, email me.
            while($row = mysql_fetch_assoc($check_result))
            {
                 //$existing_email  = $row['email'];
                 //$existing_first_name  = $row['first_name'];
                 $existing_user_id  = $row['user_id'];
            }
       }
	}

	 // IF 1) NOT EMPTY 2) EXISTING ID IS SAME AS PASSSED IN ID
    if (  !empty ( $existing_user_id ) && isset ( $existing_user_id ) && $existing_user_id != $member_id )
    {
		$error = "email_in_diff_account";
		echo $error;
    }
    else
    {
		// Create a guid out of member_id and question.
		$md5c = md5($member_id.$question);

		// All validated ok, now add to db.
		$sql = "insert into questions ( member_id , question , date , platform ,  guid , privacy ) values ( ".$member_id." ,'".$question."' , NOW() , '".$platform."' , '".$md5c."' , ".$privacy.") ";

		$result = mysql_query ( $sql );

		$new_question_id = mysql_insert_id();

		if(!$result)
		{
			$error_message = mysql_error( );

			$pos = strpos ( $error_message ,  'Duplicate entry' );

			if($pos === false)
			{
				 // Send me an email with the error:
				 //$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
				 //$to_email_address = 'alex.genadinik@gmail.com';
				 //$error_subject = 'Error when adding a question';
				 //$contents = 'Error in add_question_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

				 //mail($to_email_address, $error_subject, $contents, $from);

				 // Make an error message
				 $error = "error_adding_question";
				 echo $error;
			}
			else
			{
				// string needle found in haystack
				$error = "error_duplicate_question";
				echo $error;

				 // Send me an email with the error:
				 //$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
				 //$to_email_address = 'alex.genadinik@gmail.com';
				 //$error_subject = 'Error when adding a question - duplicate';
				 //$contents = 'Error in add_question_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

				 //mail($to_email_address, $error_subject, $contents, $from);
			}
		}
		else
		{
			// If no error just output the question
			echo $new_question_id;

			// Now email me that someone entered a question :)
			$from = "from: new question@problemio.com";  // From: webmaster@example.com
			$to_email_address = 'alex.genadinik@gmail.com';
			$error_subject = 'Someone entered a new question';
			$contents = 'Hi,

	Someone entered a new question.  Member id: '.$member_id.' and

	Here is the question: '.$question;

			mail($to_email_address, $error_subject, $contents, $from);
		}

    }






// Check if this user is already in the database
  // If yes, see that his email is set. If set, don't change it.
  // If no, check if the email they gave exists anywhere in db already.
    // If no proceed to update
    // If yes, email me about it
// If no, send me an email about it.


	// TODO: NOW UPDATE THAT USER ID WITH NAME AND PASSWORD
	$select_user = "select user_id , email from users where user_id = ".$member_id;

	$result = mysql_query ( $select_user );

	if(!$result)
	{
		// EMAIL ME THERE WAS AN ERROR
		//$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$error_subject = 'Error when getting user';
		//$contents = 'Error in add_question_mobile.php - here is the sql: '.$select_user.' and here is the error: '.mysql_error();

		//mail($to_email_address, $error_subject, $contents, $from);
	}
	else
	{
		// CHECK IF THERE WERE MORE THAN 0 RESULTS FOR USER WITH THIS USER ID.
		if (mysql_num_rows($result) > 0 )
		{
			// USER EXISTS, SO NOW
			// CHECK if users email is already in the database!!!!!

			$check_email_in_db = 'select user_id , first_name from users where email = "'.$email.'"';

			$email_result = mysql_query ( $check_email_in_db );

            if(!$email_result)
            {
            	// This means there was an error

            	//$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
            	//$to_email_address = 'alex.genadinik@gmail.com';
            	//$error_subject = 'Error selecting user by email';
            	//$contents = 'Error in add_question_mobile.php - when trying to select the user by email, I get this error: '.mysql_error();

                //mail($to_email_address, $error_subject, $contents, $from);
            }
            else
            {
            	// Check if there is more than 0 matches for this email.
            	if (mysql_num_rows($email_result) > 0 )
            	{
            		// That means the email is already in the database. So just check if the current user id
            		// is same as the user_id that is already being used by this email.

            		// If its same, everything is ok, if it is not same, email me.

            		 while($row = mysql_fetch_assoc($email_result))
                     {
                              $existing_email  = $row['email'];
                              $existing_first_name  = $row['first_name'];
                              $existing_user_id  = $row['user_id'];
                     }

                     if ( $existing_user_id == $member_id )
                     {
                         // That means its the current account and everything is ok and if name is same as passed in name, 							 // then I don't need to do anything because everything is set.
                         if ( $existing_first_name != $name )
                         {
                         	// TODO: only here I need to update the user to set his name right.
                         	//error_log ( "---------------------- in add_question_mobile.php - the name of the person does not match the previous name and I still need to update it.");
                         }
                     }
                     else
                     {
                         // Email me that the users current id is different from the id to which the same email was previously assigned.
                         //$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
                         //$to_email_address = 'alex.genadinik@gmail.com';
                         //$error_subject = 'Error when getting user';
                         //$contents = 'Error in add_question_mobile.php - when trying to update the users information, their email seems to appear in two separate spots in the code base.  Here is member_id: '.$member_id.' and email: '.$email.' and name: '.$name;

                         //mail($to_email_address, $error_subject, $contents, $from);

                         // TODO: ....make sure this shit doesn't happen.
                     }
            	}
            	else
            	{
            		// Email is not in the database and I can proceed
                    // UPDATE THE USER
                    $update_user = 'update users set email = "'.$email.'" , first_name = "'.$name.'" where user_id = '.$member_id;

                    $update_result = mysql_query ( $update_user );

                    if(!$update_result)
                    {
                        // EMAIL ME THERE WAS AN ERROR
                        //$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
                        //$to_email_address = 'alex.genadinik@gmail.com';
                        //$error_subject = 'Error updating user information';
                        //$contents = 'Error in add_question_mobile.php - here is the sql: '.$update_user.' and here is the error: '.mysql_error();

                        //mail($to_email_address, $error_subject, $contents, $from);
                    }
            	}
            }
		}
		else
		{
			// THERE WAS NO USER.
			//$from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
			//$to_email_address = 'alex.genadinik@gmail.com';
			//$error_subject = 'Error when updating user';
			//$contents = 'Error in add_question_mobile.php - tried to update the user with name and password,
			//but there was no user_id. Here is member_id: '.$member_id.' and email: '.$email.' and name: '.$name;

			//mail($to_email_address, $error_subject, $contents, $from);
		}
	}
}





?>
