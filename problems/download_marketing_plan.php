<?php
include '../connect.php';

$plan_id = mysql_real_escape_string($_REQUEST["plan_id"]);
$email = mysql_real_escape_string($_REQUEST["email"]);

//error_log ( ".......DEBUG problem_id: ".$problem_id);


$business_plan_name = "markting_plan_".$plan_id.".txt";









// 1) Get the list of topics and the comments for each.
$select_stuff = "select comment_id , section_name , comment , solution_part , display_order , first_name , name from
marketing_sections
left join marketing_sections_comments on
marketing_sections.section_id = marketing_sections_comments.solution_part and plan_id = ".$plan_id."
left join marketing_plans on
marketing_sections_comments.plan_id = marketing_plans.marketing_plan_id
left join users on
marketing_plans.member_id = users.user_id
where display_order > -90
order by display_order , comment_id";

$result = mysql_query ( $select_stuff );

if(!$result)
{
	// Send me an email with the error:
	//$from = "from: download_marketing_plan_error@problemio.com";
	//$to_email_address = 'alex.genadinik@gmail.com';
	//$error_subject = 'Error in download marketing plan';
	//$contents = 'Error in download_marketing_plan.php - when querying, here is the sql: '.$select_stuff.' and here is the error: '.mysql_error();

	//mail($to_email_address, $error_subject, $contents, $from);
}
else
{
            	// Now loop through the solutions.
            	if (mysql_num_rows($result) > 0 )
            	{
            		$current_section_name = "";
            		$str = "Marketing Plan For: ";
            		$counter = 0;

            		while($row = mysql_fetch_assoc($result))
            		{
            			if ( $counter == 0 )
            			{
                            $problem_title = $row['name'];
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



$contents = "Your marketing plan is attached in plain text format.

The reason we attach the marketing plan in plain text format is for you to then transfer it to your preference of PDF or Word document and style it as you like.  We only send the contents of the document and leave the styling up to you.

We sincerely hope the app was useful to you and wish you much luck in your venture.";



            		$fp = fopen( $business_plan_name , 'w+');
            		fwrite($fp, $str);
            		fclose($fp);
            		// Now send an email with that attachment.

$from = "MarketingPlanApp@problemio.com";
$to = $email;
$subject = 'Your marketing plan attached';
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


 unlink($business_plan_name);


//            		mail($to, $subject, $contents, $headers);
            	}



}




?>
