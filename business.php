<?php
include 'connect.php';
include 'global.php';

// Check if user is logged in.
$member_id = $_SESSION['user_id'];

// GET PARAMETER.
$business_id = mysql_real_escape_string($_REQUEST['business_id']);

// 1) GET BUSINESS NAME AND PERSON NAME WHO MADE IT.

	$select_business = "select problem_id , problem_title , is_private , first_name from problems
	left join users on
	problems.creator_member_id = users.user_id
	where problem_id = ".$business_id;

	$result = mysql_query($select_business);

	if(!$result)
	{
		// Email me the error
		$from = "from: OYOY1@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting all problems in mobile';
		$contents = 'Hi, in get_all_problems_mobile.php, while getting all problems for user, did this sql: '.$select_member_problems.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);

            $error = "all_problems_db_error";
            echo $error;
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
            while($row = mysql_fetch_assoc($result))
            {
            	$business = $row['problem_title'];
		        $first_name = $row['first_name'];
		    }
		}
		else
		{
			// First email me that this happened:
            $from = "from: OHOH@problemio.com";  // From: webmaster@example.com'
            $to_email_address = 'alex.genadinik@gmail.com';
            $subject = 'No problems found';
            $contents = 'Hi, in get_all_problems_mobile.php, while getting problems, no problems.';

            mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_problems";
            echo $error;
		}
	}


// 2) GET COMMENTS AND SECTIONS.
$sql = "select s.display_order, s.section_name, s.solution_section_id ,count(c.comment_id)
AS comment_count
from solution_sections s
left outer join suggested_solution_comments c
ON (c.solution_part = s.solution_section_id) AND problem_id = ".$business_id."
where display_order > -90
group by s.display_order, s.section_name, s.solution_section_id
order by display_order";

$sections_result = mysql_query($sql);

	if(!$sections_result)
	{
		// Email me the error
		$from = "from: get_discussion_topics_mobile_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting solution_sections in mobile';
		$contents = 'Hi, in get_discussion_topics_mobile.php, while getting all problems for user, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($sections_result) > 0 )
		{

		}
		else
		{
			// No problems for this user.

			// First email me that this happened:
            $from = "from: brr@problemio.com";  // From: webmaster@example.com'
            $to_email_address = 'alex.genadinik@gmail.com';
            $subject = 'No problems found for user';
            $contents = 'Hi, in get_users_problems_mobile.php, while getting problems for user, no problems here is member id: '.$member_id;

            mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_solution_topics";
            echo $error;
		}
	}






?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML+RDFa 1.0//EN"
    "http://www.w3.org/MarkUp/DTD/xhtml-rdfa-1.dtd">
<html>
<head>

<?php
printGoogleAnalytics();
?>

<META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW">

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

	<meta name="description" content="List of different kinds of problems and the general categories under which problems can be grouped." />

	<title property="dc:title">Problem Categories - Problemio</title>
	<link rel="shortcut icon" type="image/x-icon" href="http://www.problemio.com/img/ui/favicon.jpg">

<!--
	<link rel="stylesheet" type="text/css" href="http://jqueryui.com/themes/base/jquery.ui.all.css"/>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js"></script>
	<script type="text/javascript" src="http://www.problemio.com/js/problemio.js"></script>
-->

    <link rel="stylesheet" type="text/css" href="main.css"/>
    <link rel="stylesheet" type="text/css" href="menusystem.css"/>
    <link rel="stylesheet" type="text/css" href="messaging.css"/>
    <link rel="stylesheet" type="text/css" href="buttons.css"/>
	<link rel="stylesheet" type="text/css" href="common_elements.css"/>

</head>


<body>

<div class="container">

<?php
include("divs/header_internal.php");
?>

<!-- Main area of the page -->
<div id="layout" class="content">
<p>
<h1 class="page_title"><center>Latest</center></h1>
</p>
    <div>
    <?php

// Validate the call
if ( empty ( $member_id ) || !isset ( $member_id ) || !is_numeric ( $member_id ) || $member_id != "1" )
{
	echo '<p>Please log in</p>';
}
else
{
    echo '<p>Business: '.$business.'</p>';
    echo '<p>By: '.$first_name.'</p>';



    		if (mysql_num_rows($sections_result) > 0 )
		    {
		            while($row = mysql_fetch_assoc($sections_result))
		            {
		                $section_name = $row['section_name'];
		                $comment_count = $row['comment_count'];
		                $solution_section_id = $row['solution_section_id'];

		                echo '<p>
		                <a href="http://www.problemio.com/business_topic.php?topic_id='.$solution_section_id.'&business_id='.$business_id.'">
		                '.$section_name.' ('.$comment_count.')</a></p>';
		            }
		    }
		    else
		    {
		        	echo '<p>There are no items yet. </p>';
		    }
}
    ?>
    </div>
<?php
include("divs/footer.php");
?>

</div> <!-- Closing the body of this thing -->

<div id="loginpopup" style="display: none;">
<?php
include 'auth/login_form.php';
?>
</div>

<div id="createprofilepopup" style="display: none;">
<?php
include 'auth/create_profile_form.php';
?>
</div>

<?php
// Show div that spins when something is happening
include 'divs/loading.php';
?>

</body>
</html>