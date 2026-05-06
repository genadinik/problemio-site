<?php
include '../connect.php';

// Now put a new blank-ish user into the database and return their user id. :)


$email = null;
$name = null;
$password = "null";

$sql = "INSERT INTO users(email, first_name , user_pass, join_date , last_login, agreed_terms)
                    VALUES(null,
                           '" .$name . "',
                           '" . sha1($password) . "', NOW() , NOW(), true)";

$result = mysql_query($sql);


$new_user_id = mysql_insert_id();

echo $new_user_id;


// TODO: get rid of unique email constraint. :)
// If I drop a unique constrain

if(!$result)
{
		$error_message = mysql_error();

		$pos = strpos ( $error_message ,  'Duplicate entry' );

        if($pos === false)
        {
                    // Email me the error
                    //$from = "from: create_profile_mobile_error@problemio.com";  // From: webmaster@example.com'
                    //$to_email_address = 'alex.genadinik@gmail.com';
                    //$subject = 'Error while creating account from mobile!!!';
                    //$contents = 'Hi, in create_profile_mobile.php, while inserting profile, did this sql: '.$sql.' and got this error: '.mysql_error();

                    //mail($to_email_address, $subject, $contents, $from);
        }
        else
        {
                 	// string needle found in haystack
                    //$from = "from: create_profile_mobile_error@problemio.com";  // From: webmaster@example.com'
                    //$to_email_address = 'alex.genadinik@gmail.com';
                    //$subject = 'Dup email error in increment !!!';
                    //$contents = 'Hi, this sql: '.$sql.' and got this error: '.mysql_error();

                    //mail($to_email_address, $subject, $contents, $from);
        }
}
else
{
    	// 1 to me telling me someone signed up
    	$from = "from: Welcome@problemio.com";  // From: webmaster@example.com'
    	$to_email_address = 'alex.genadinik@gmail.com';
    	$subject = 'New user downloded in Problemio using moobile!';
    	$contents = 'New downloaded of the business coach app';

    	mail($to_email_address, $subject, $contents, $from);
}


?>
