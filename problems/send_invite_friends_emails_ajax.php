<?php
include '../connect.php';
include '../global.php';

	$problem_id = $_POST['problem_id'];
	$message = $_POST['comment'];
	//$subject = $_POST['email_subject'];
	$emails   = $_POST['email_addresses'];
	$sender_name   = $_POST['sender_name'];

	// Check if email message is empty
	if ( !isset( $message ) )
	{
		$errors[] = 'The message of the email can not be empty.  Please write the invitation message to your friends.';
	}

	// Check if email subject is empty
	//if ( !isset( $subject ) )
	//{
	//	$errors[] = 'The subject of the email can not be empty.  Please add the message subject.';
	//}

	// Check if email subject is empty
	if ( !isset( $emails ) )
	{
		$errors[] = 'The emails addresses field can not be empty.  Please enter the email addresses of your friends whom you wish to invite';
	}

	// Now check for errors
	if(!empty($errors)) /*check for an empty array, if there are errors, they're in this array (note the ! operator)*/
	{
		$errz = '';
		echo '<p><span class="red">Uh-oh.. a couple of fields are not filled in correctly..</p>';
        echo '<ul>';
        foreach($errors as $key => $value) /* walk through the array so all the errors get displayed */
        {
            echo '<li>' . $value . '</li>'; /* this generates a nice error list */
            $errz = $errz . ' | '.$value;
        }
        echo '</span></ul>';

        $entries = 'emails: '.$emails.' | Subject: '.$subject.' | Message: '.$message;

        // Email me that this error happened since it is crucial
        //$from = "from: invite_friends_email_error@problemio.com";  // From: webmaster@example.com'
        //$to_email_address = 'alex.genadinik@gmail.com';
        //$subject = 'Validation error while inviting friends through email!';
        //$contents = 'Hi, in send_invite_friends_email_ajax.php, while validating entries. Here are the entries: '.$entries.' and here are the validation error: '.$errz;

        //mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Get the delimited emails list.
		$many_emails = explode("," , $emails);


		if ( empty ( $sender_name ) || !isset ( $sender_name ) )
		{
			$subject = "Your Friend Wants To Brainstorm a Solution To a Problem With You";
		}
		else
		{
			$subject = $sender_name." Wants To Brainstorm a Solution To a Problem With You";
		}

		foreach ($many_emails as &$value)
		{
            $from = "from: Problemio@problemio.com";  // From: webmaster@example.com'

            mail($value, $subject, $message, $from);
		}

//		echo '<p><h3>Your Invitation Was Sent Successfully!</h3></p>';
	}


?>

