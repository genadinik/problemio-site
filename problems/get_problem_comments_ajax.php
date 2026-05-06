<?php
include '../connect.php';
include '../global.php';
include("../utils/api/problems.php");

$problem_id = mysql_real_escape_string($_POST["problem_id"]);

// Get member_id from session
$member_id = $_SESSION['user_id'];

// Validate the call
if ( empty ( $problem_id ) || !isset ( $problem_id ) )
{
	//error_log ( ".......error validating the problem in get_problem_comments_ajax - no id");

	$error = "no_problem_id";
	echo $error;
}
else
{
		// Display the comments
        getProblemComments ( $problem_id , $member_id );
}
?>
