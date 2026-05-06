<?php
include '../connect.php';
include '../global.php';

	$select_questions = "select question_id , question , platform , privacy , date_updated from questions order by  question_id desc limit 500";
	// date
// date_updated desc,




// lems = "select problem_id , problem_title , problem_date , platform from problems where is_private = 0
//order by date_updated desc ,problem_id desc limit 1500";

	$result = mysql_query($select_questions);

	if(!$result)
	{
		// Email me the error
		//$from = "from: questions_error@problemio.com";  // From: webmaster@example.com'
		//$to_email_address = 'alex.genadinik@gmail.com';
		//$subject = 'Error while getting questions in admin';
		//$contents = 'Hi, in q_list.php, while getting all problems for user, did this sql: '.$select_questions.' and got this is the error: '.mysql_error();

		//mail($to_email_address, $subject, $contents, $from);

            $error = "all_QUESTIONS_db_error";
            echo $error;
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{

		}
		else
		{
			// First email me that this happened:
            $from = "from: OHOH@problemio.com";  // From: webmaster@example.com'
            $to_email_address = 'alex.genadinik@gmail.com';
            $subject = 'No problems found';
            $contents = 'Hi, in q_list.php, while getting problems, no problems.';

            mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_problems";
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

	<title property="dc:title">Questions - Problemio</title>
	<link rel="stylesheet" type="text/css" href="http://jqueryui.com/themes/base/jquery.ui.all.css"/>

	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js"></script>
	<script type="text/javascript" src="http://www.problemio.com/js/problemio.js"></script>


    <link rel="stylesheet" type="text/css" href="../main.css"/>
    <link rel="stylesheet" type="text/css" href="../menusystem.css"/>
    <link rel="stylesheet" type="text/css" href="../messaging.css"/>
    <link rel="stylesheet" type="text/css" href="../buttons.css"/>
	<link rel="stylesheet" type="text/css" href="../common_elements.css"/>

</head>


<body>

<div class="container">

<?php
include("../divs/header_internal.php");
?>

<!-- Main area of the page -->
<div id="layout" class="content">
<p>
<h1 class="page_title"><center>Latest</center></h1>
</p>
    <div>
    <?php
    		// Check if user is logged in.
			$member_id = $_SESSION['user_id'];

			// Validate the call
			if ( empty ( $member_id ) || !isset ( $member_id ) || !is_numeric ( $member_id ) || $member_id != "1" )
			{
				echo '<p>Please log in</p>';
			}
			else
			{
				if (mysql_num_rows($result) > 0 )
				{
						while($row = mysql_fetch_assoc($result))
						{
							$question_id = $row['question_id'];
							$question = $row['question'];
							//$date = $row['date'];
							$platform = $row['platform'];
							$privacy = $row['privacy'];

							echo '<p><a href="http://www.problemio.com/question.php?question_id='.$question_id.'">'.$question.'</a>  (from '.$platform.' <strong>'.$privacy.'</strong>)</p>';
							// on '.$date.'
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
include("../divs/footer.php");
?>

</div> <!-- Closing the body of this thing -->

<div id="loginpopup" style="display: none;">
<?php
include '../auth/login_form.php';
?>
</div>

<div id="createprofilepopup" style="display: none;">
<?php
include '../auth/create_profile_form.php';
?>
</div>

<?php
// Show div that spins when something is happening
include '../divs/loading.php';
?>

</body>
</html>