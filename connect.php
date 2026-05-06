<?php
	//set the database connection variables

	$dbHost = "localhost:3306";
	$dbUser = "hiking";
	$dbPass = "sasha17";
	$dbDatabase = "problem";

	//connet to the database
	$db = mysql_connect($dbHost, $dbUser, $dbPass) or die ("Error connecting to database.");
	mysql_select_db($dbDatabase, $db) or die ("Error: Couldn't select the database.");



// Check if it looks suspicious and contains hacking strings
function hasSuspiciousHackerStrings ( $comment )
{
	$comment = preg_replace('/( {2,}|^ )/em', 'str_repeat(" ", strlen("\1"))', $comment);

	// Change every character to lower case
	$comment = strtolower( $comment );

	if ( strpos( $comment , 'select' ) != false ||
		strpos( $comment , 'union' ) != false ||
		strpos( $comment , 'union select' ) != false ||
		strpos ( $comment , 'insert into' ) != false ||
		strpos ( $comment , 'drop table' ) != false ||
		strpos ( $comment , 'drop index' ) != false ||
		strpos ( $comment , 'drop database' ) != false ||
		strpos ( $comment , 'drop user' ) != false ||
		strpos ( $comment , 'delete from' ) != false ||
		strpos ( $comment , 'alter table' ) != false )
	{
		return 'true';
	}
	else
	{
		return 'false';
	}
}

// Convert unusual characters
function makeTextSafe ( $text )
{
	$text = strip_tags( $text );

	//Lets make it safer before we use it
	$text = htmlentities($text);

	return $text;
}

function isProperNumericIdFormat ( $potentialId )
{
	if ( is_numeric ( $potentialId ) && strlen ( $potentialId ) < 10 )
	{
		return 'true';
	}
	else
	{
		return 'false';
	}
}

?>