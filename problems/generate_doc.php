<?php
include '../connect.php';

$problem_id = mysql_real_escape_string($_REQUEST["problem_id"]);

//error_log ( ".......DEBUG problem_id: ".$problem_id);


$business_plan_name = "business_plan_".$problem_id.".txt";

// 1) Get the persons name
$person_sql = "select first_name , email from users
left join problems on
users.user_id = problems.creator_member_id where problem_id = ".$problem_id;

$person_result = mysql_query ( $person_sql );

if(!$person_result)
{
                    // Send me an email with the error:
                    $from = "from: generate_doc_error@problemio.com";
                    $to_email_address = 'alex.genadinik@gmail.com';
                    $error_subject = 'Error in generate_doc getting the person';
                    $contents = 'Error in generate_doc.php - when getting author, here is the sql: '.$person_sql.' and here is the error: '.mysql_error();

                    mail($to_email_address, $error_subject, $contents, $from);
}
else
{
	if (mysql_num_rows($person_result) > 0 )
	{
		while($row = mysql_fetch_assoc($person_result))
		{
               $user_email = $row['email'];
               $first_name = $row['first_name'];
        }
    }
}








// 1) Get the list of topics and the comments for each.
$select_stuff = "select comment_id , section_name , comment , solution_part , display_order , first_name , problem_title , email from
solution_sections
left join suggested_solution_comments on
solution_sections.solution_section_id = suggested_solution_comments.solution_part and problem_id = ".$problem_id."
left join problems on
suggested_solution_comments.problem_id = problems.problem_id
left join users on
problems.creator_member_id = users.user_id
where display_order > -90
order by display_order , comment_id";

$result = mysql_query ( $select_stuff );

if(!$result)
{
                    // Send me an email with the error:
                    $from = "from: generate_doc_error@problemio.com";
                    $to_email_address = 'alex.genadinik@gmail.com';
                    $error_subject = 'Error in generate_doc';
                    $contents = 'Error in generate_doc.php - when querying, here is the sql: '.$select_stuff.' and here is the error: '.mysql_error();

                    mail($to_email_address, $error_subject, $contents, $from);
}
else
{
            	// Now loop through the solutions.
            	if (mysql_num_rows($result) > 0 )
            	{
            		$current_section_name = "";
            		$str = "Business Plan For: ";
            		$counter = 0;

            		while($row = mysql_fetch_assoc($result))
            		{
            			if ( $counter == 0 )
            			{
                            $problem_title = $row['problem_title'];
                            $str = $str." ".$problem_title."\n";
            			}

            			$counter = $counter + 1;

                        //$current_section_name = $section_name = $row['section_name'];

            			// If empty, print and assign as the first thing.
            			// If not empty, check if same as current.
            			// If not same, print and reassing.
            			// If same, do nothing.

            			$comment = $row['comment'];
                        $section_name = $row['section_name'];
                        //$solution_part = $row['solution_part'];


                        if ( empty ( $current_section_name ) || !isset ( $current_section_name ) )
                        {
                        	$current_section_name = $section_name;

                        	$str = $str."\n\n".$current_section_name;
                        }
                        else
                        {
                        	if ( $current_section_name != $section_name )
                        	{
                               $current_section_name = $section_name;

                               $str = $str."\n\n".$current_section_name;
                        	}
                        }

                        echo '<p>Section_name: '.$section_name.' and comment: '.$comment.'</p>';

                        $str = $str."\n\n".$comment;

            		}

// TESTING THAT THE CONTENT OF THE ATTACHMENT GOT MADE
                    $from = "from: generate_doc_error@problemio.com";
                    $to_email_address = 'alex.genadinik@gmail.com';
                    $error_subject = 'Testing generate_doc';
                    $contents = 'This is supposed to be the content of the attachment: '.$str;

                    //mail($to_email_address, $error_subject, $contents, $from);


$contents = "Dear ".$first_name.",

Your business plan is attached in plain text format.

The reason we attach the business plan in plain text format is for you to then transfer it to your preference of PDF or Word document and style it as you like.  We only send the contents of the document and leave the styling up to you.

We sincerely hope the app was useful to you and wish you much luck in your venture.";



            		$fp = fopen( $business_plan_name , 'w+');
            		fwrite($fp, $str);
            		fclose($fp);
            		// Now send an email with that attachment.

$from = "BusinessPlanApp@problemio.com";
$to = $user_email;
$subject = 'Your business plan attached';
$headers = "From: $from";

// boundary
$semi_rand = md5(time());
$mime_boundary = "==Multipart_Boundary_x{$semi_rand}x";

// headers for attachment
$headers .= "\nMIME-Version: 1.0\n" . "Content-Type: multipart/mixed;\n" . " boundary=\"{$mime_boundary}\"";

// multipart boundary
$message = "--{$mime_boundary}\n" . "Content-Type: text/plain; charset=\"iso-8859-1\"\n" .
    "Content-Transfer-Encoding: 7bit\n\n" . $contents. "\n\n";


// preparing attachments
$message .= "--{$mime_boundary}\n";
$fp =    fopen( $business_plan_name ,"rb");
$data =    fread($fp,filesize($business_plan_name));
fclose($fp);
$data = chunk_split(base64_encode($data));
$message .= "Content-Type: application/octet-stream; name=\"".basename($business_plan_name)."\"\n" .
    "Content-Description: ".basename($business_plan_name)."\n" .
    "Content-Disposition: attachment;\n" . " filename=\"".basename($business_plan_name)."\"; size=".filesize($business_plan_name).";\n" .
    "Content-Transfer-Encoding: base64\n\n" . $data . "\n\n";
$message .= "--{$mime_boundary}--";








mail($to, $subject, $message, $headers);


//  unlink($business_plan_name);


//            		mail($to, $subject, $contents, $headers);
            	}



}




?>
