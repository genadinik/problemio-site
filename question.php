<?php
include 'connect.php';
include 'global.php';

// Check if user is logged in.
$member_id = $_SESSION['user_id'];

// GET PARAMETER.
$question_id = mysql_real_escape_string($_REQUEST['question_id']);

// 1) GET BUSINESS NAME AND PERSON NAME WHO MADE IT.

	$select_q = "select question , first_name from questions left join users on questions.member_id = users.user_id where question_id = ".$question_id;

	$result = mysql_query($select_q);

	if(!$result)
	{
		// Email me the error
		$from = "from: question_admin_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting question in admin';

		$contents = 'Hi, in question.php, while getting question for user, did this sql: '.$select_q.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);

            $error = "q_db_error";
            echo $error;
	}
	else
	{
		// Check if there are rows.
		if (mysql_num_rows($result) > 0 )
		{
            while($row = mysql_fetch_assoc($result))
            {
            	$question = $row['question'];
		        $first_name = $row['first_name'];
		    }
		}
		else
		{
			// First email me that this happened:
            $from = "from: q_admin_error@problemio.com";  // From: webmaster@example.com'
            $to_email_address = 'alex.genadinik@gmail.com';
            $subject = 'No question found';
            $contents = 'Hi, in question.php, while getting question, no question.';

            mail($to_email_address, $subject, $contents, $from);

            // Now make the error
            $error = "no_question";
            echo $error;
		}
	}


// 2) GET COMMENTS AND SECTIONS.
$sql = "select question_comment_id , member_id , first_name , comment from question_comments left join users on users.user_id = question_comments.member_id where question_id = ".$question_id." order by question_comment_id";

$sections_result = mysql_query($sql);

	if(!$sections_result)
	{
		// Email me the error
		$from = "from: get_question_discussion_mobile_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting question discussion in mobile';
		$contents = 'Hi, in question.php, while getting all comments, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);
	}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML+RDFa 1.0//EN"
    "http://www.w3.org/MarkUp/DTD/xhtml-rdfa-1.dtd">
<html>
<head>



<META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW">

	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

	<meta name="description" content="List of different kinds of problems and the general categories under which problems can be grouped." />

	<title property="dc:title">Problem Categories - Problemio</title>
	<link rel="shortcut icon" type="image/x-icon" href="http://www.problemio.com/img/ui/favicon.jpg">

	<link rel="stylesheet" type="text/css" href="http://jqueryui.com/themes/base/jquery.ui.all.css"/>

	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js"></script>
	<script type="text/javascript" src="http://www.problemio.com/js/problemio.js"></script>

    <link rel="stylesheet" type="text/css" href="main.css"/>
    <link rel="stylesheet" type="text/css" href="menusystem.css"/>
    <link rel="stylesheet" type="text/css" href="buttons.css"/>
	<link rel="stylesheet" type="text/css" href="common_elements.css"/>

<script type="text/javascript" >
$(function()
{
	$("#add_comment input[type=submit]").click(function()
	{
	alert("1");
		var question_id = $("#question_id").val();
		var user_id = $("#user_id").val();
		var comment = $("#comment").val();

		var dataString = 'comment=' + comment + '&user_id=' + user_id + '&question_id=' + question_id;

		if( comment == '' || user_id == '' )
		{
			alert ('error');
		}
		else
		{
			// First check if user is logged in
			$.ajax({
				type: "POST",
				url: "/auth/check_login.php",
				dataType: "json",
				success: function(json)
				{
				alert("ok");
					// Now add the category
                    $.ajax({
                    	type: "POST",
                        url: "/problems/add_question_comment_mobile.php",
                        data: dataString ,
                        success: function(data)
                        {
                            // Here can update the right side of the screen with the newly entered information
alert("success");
                        },
                        error: function(data)
                        {
alert("error");
  						}
  					});

					return false;
				},
				error: function(json)
				{
				alert("error2");
					// Open the login dialog box.
					$("#loginpopup").dialog();

					return false;
				}
			});
		}

		return false;
	});


}); // Closing of the entire block for $(function(){ which is an equivalent for document.ready check


</script>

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
    echo '<p>Question: '.$question.'</p>';
    echo '<p>By: '.$first_name.'</p>';

    		if (mysql_num_rows($sections_result) > 0 )
		    {
		            while($row = mysql_fetch_assoc($sections_result))
		            {
		   				$comment = $row['comment'];
		                $first_name = $row['first_name'];

		                echo '<p>'.$first_name.': '.$comment.'</p>';
		            }
		    }
		    else
		    {
		        	echo '<p>There are no items yet. </p>';
		    }
?>

                  <form id="add_comment" class="comment_form" name="problem_comment_form"
                  action="problems/add_question_comment_mobile.php" method="post">
                       <p>
                          <textarea name="comment" cols=70 rows=6 id="comment"></textarea>
                       </p>
                       <p>
                          <input type="hidden" id="question_id" name="problem_id" value="<?php echo $question_id; ?>" />
                          <input type="hidden" id="user_id" name="problem_id" value="<?php echo $member_id; ?>" />

                          <input type="submit" class="button" value="Add Message"></input>
                       </p>
                  </form>

<?php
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