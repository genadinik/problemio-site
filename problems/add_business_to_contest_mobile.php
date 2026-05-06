<?php
include '../connect.php';

// Now do the add-problem stuff
$member_id = mysql_real_escape_string($_REQUEST['user_id']);
$business_desc = mysql_real_escape_string($_REQUEST['business_desc']);
$platform = mysql_real_escape_string($_REQUEST['platform']);
$device_id = mysql_real_escape_string($_REQUEST['device_id']);
$name = mysql_real_escape_string($_REQUEST['person_name']);
$business_name = mysql_real_escape_string($_REQUEST['business_name']);
//$url = mysql_real_escape_string($_REQUEST['url']);




// Validate the call
if ( empty ( $device_id ) || !isset ( $device_id ) )
{

	error_log ( ".......error no device id");

	$error = "no_device_id";
	echo $error;
}
else
if ( empty ( $business_desc ) || !isset ( $business_desc ) )
{
	error_log ( ".......error no busines description");


	$error = "no_desc";
	echo $error;
}
else
{
	// Create a guid out of member_id and question.
	$md5c = md5($device_id.$business_name);

	// All validated ok, now add to db.
	$sql = "insert into contest_entries (  person_name , date , platform ,  guid , business_name , business_desc )
	values ( '".$name."' , NOW() , '".$platform."' , '".$md5c."' , '".$business_name."' , '".$business_desc."') ";

	$result = mysql_query ( $sql );

	//$new_question_id = mysql_insert_id();

	if(!$result)
	{
			$error_message = mysql_error( );

			$pos = strpos ( $error_message ,  'Duplicate entry' );

			if($pos === false)
			{
				 // Send me an email with the error:
				 $from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
				 $to_email_address = 'alex.genadinik@gmail.com';
				 $error_subject = 'Error when adding a question';
				 $contents = 'Error in add_question_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

				 mail($to_email_address, $error_subject, $contents, $from);

				 // Make an error message
				 $error = "error_adding_question";
				 echo $error;
			}
			else
			{
				// string needle found in haystack
				//$error = "error_duplicate_problem";
				//echo $error;

				 // Send me an email with the error:
				 $from = "from: add_question_mobile_error@problemio.com";  // From: webmaster@example.com
				 $to_email_address = 'alex.genadinik@gmail.com';
				 $error_subject = 'Error when adding a question - duplicate';
				 $contents = 'Error in add_question_mobile.php - here is the sql: '.$sql.' and here is the error: '.mysql_error();

				 mail($to_email_address, $error_subject, $contents, $from);
			}
    } // closes if
    else
    {
    	echo "200";
    }
} // closes else





?>
