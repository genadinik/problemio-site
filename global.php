<?php
/* this file needs to be included in every user-facing script that serves ads  */

/* this will prevent "PHP Warning:  Cannot modify header information - headers already sent.." */
ob_start();

/* this will make session cookie work for both http://www.problemio.com and http://problemio.com
 * session cookie lifetime is set to 2 hours
 */
session_set_cookie_params("720000", "/", ".problemio.com");

/* it is better to have session_start here rather then in every page
 * session_start needs to be called before any headers sent to not trigger php warning */
session_start();

global $production;
$production = true;

/*============================== ad pacement utils ===============================*/
/*
 * this helper module will simplify ads placement in production and simulate ads in development.
 * It will allow to turn of the ads for the user with premium account.
 *
 * To use this module:
 * in the head, where google site verification needs to be included, add the following

	<?php
	printGoogleSiteVerification();
	?>

* in the page, where ads needs to be inserted, add the following lines (example):

	<?php
		//printGoogleAdPlacement(7425893768, 250, 250, '10/11/10');
	?>

 */

function printGoogleSiteVerification()
{
	global $production;

	if($production===true)
	{
$verifyStr = <<<EOT
		<meta name="alexaVerifyID" content="q_1zSh39iYcC3jcAMKE89skisBo" />
EOT;
echo $verifyStr;

	}
}

/* =============== end of ad placement utils =================== */
	  	//$str.= 'var _gaq = _gaq || [];'."\n";
	  	//$str.= '_gaq.push(["_setAccount", "UA-9425856-20"]);'."\n";
	  	//$str.= '_gaq.push(["_trackPageview"]);'."\n";
/* ===================== google anaytics ========================*/
function printGoogleAnalytics()
{
//	if($production == true)
//	{
$str = <<<EOT
<script async type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-9425856-22']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>


EOT;
echo $str;
//	}
}
/* ===================== end of google analytics ========================*/
?>