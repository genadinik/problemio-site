<?php
include 'connect.php';
include 'global.php';

// Get member_id from session
$member_id = $_SESSION['user_id'];

$business_id = mysql_real_escape_string($_REQUEST['business_id']);
$topic_id = mysql_real_escape_string($_REQUEST['topic_id']);

	$sql = "select comment_id , suggested_solution_comments.problem_id , suggested_solution_id , commenter_id , comment , solution_part , suggested_solution_comments.date , first_name , last_name , is_private from suggested_solution_comments
	left join users on
	suggested_solution_comments.commenter_id = users.user_id
	left join problems on
	suggested_solution_comments.problem_id = problems.problem_id
	where suggested_solution_comments.problem_id = ".$business_id." and solution_part = ".$topic_id;

$result = mysql_query($sql);

	if(!$result)
	{
		// Email me the error
		$from = "from: get_discussion_comments_for_topic_mobile_error@problemio.com";  // From: webmaster@example.com'
		$to_email_address = 'alex.genadinik@gmail.com';
		$subject = 'Error while getting discussion comments in mobile';
		$contents = 'Hi, in get_discussion_comments_for_topic_mobile.php, while getting problem, did this sql: '.$sql.' and got this is the error: '.mysql_error();

		mail($to_email_address, $subject, $contents, $from);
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

	<link rel="stylesheet" type="text/css" href="http://jqueryui.com/themes/base/jquery.ui.all.css"/>

	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.4/jquery.min.js"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js"></script>
	<script type="text/javascript" src="http://www.problemio.com/js/problemio.js"></script>



    <link rel="stylesheet" type="text/css" href="main.css"/>
    <link rel="stylesheet" type="text/css" href="menusystem.css"/>
    <link rel="stylesheet" type="text/css" href="messaging.css"/>
    <link rel="stylesheet" type="text/css" href="buttons.css"/>
	<link rel="stylesheet" type="text/css" href="common_elements.css"/>

<script type="text/javascript" >
$(function()
{
	$("#add_comment input[type=submit]").click(function()
	{
		var business_id = $("#problem_id").val();
		var user_id = $("#user_id").val();
		var recent_topic_id = $("#recent_topic_id").val();
		var comment = $("#comment").val();

		var dataString = 'comment=' + comment + '&user_id=' + user_id + '&problem_id=' + business_id + '&recent_topic_id=' + recent_topic_id;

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
					// Now add the category
                    $.ajax({
                    	type: "POST",
                        url: "/problems/add_topic_comment_mobile.php",
                        data: dataString ,
                        success: function(data)
                        {
                            // Here can update the right side of the screen with the newly entered information

                           // $('#categories').html(data);
                        },
                        error: function(data)
                        {

  						}
  					});

					return false;
				},
				error: function(json)
				{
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
<h1 class="page_title"><center>Topic</center></h1>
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
    echo '<p>Topic: '.$topic_id.'</p>';

    		if (mysql_num_rows($result) > 0 )
		    {
		            while($row = mysql_fetch_assoc($result))
		            {
		                $comment = $row['comment'];
		                $first_name = $row['first_name'];

		                echo '<p>'.$first_name.': '.$comment.'</p><hr />';

		            }
		    }
		    else
		    {
		        	echo '<p>There are no items yet. </p>';
		    }
}

    ?>
    </div>
    <div>
    <!-- Form for adding comments -->

    <?php
    if ( $member_id == 1 )
    {
    ?>
                  <form id="add_comment" class="comment_form" name="problem_comment_form"
                  action="problems/add_topic_comment_mobile.php" method="post">
                       <p>
                          <textarea name="comment" cols=70 rows=6 id="comment"></textarea>
                       </p>
                       <p>
                          <input type="hidden" id="problem_id" name="problem_id" value="<?php echo $business_id; ?>" />
                          <input type="hidden" id="user_id" name="problem_id" value="<?php echo $member_id; ?>" />
                          <input type="hidden" id="recent_topic_id" name="problem_id" value="<?php echo $topic_id; ?>" />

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
