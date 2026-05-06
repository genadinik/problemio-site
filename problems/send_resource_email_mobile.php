<?php
include '../connect.php';

$to_email = mysql_real_escape_string($_REQUEST['to_email']);

$from = "from: Resources@problemio.com";  // From: webmaster@example.com'
$to_email_address = $to_email;
$subject = 'Resources from the Business Plan and Coach app';
$contents = 'Hi,

Here is the list of partners that we have chosen to promote within our app. We choose only the best and highly reputable organizations to promote and we hope they will be of help to you.

To create a professional website cheaply and without needing tech skills, we partnered with SquareSpace:
http://squarespace.7eer.net/c/35378/38409/1291

We even got a discount code for users of this app from SquareSpace. During checkout, enter this discount code: BUSINESSCOACH

For help marketing your site via Google search, we partnered with a company called Distilled.  They have a product called Distilled University where business owners can learn how to promote their site in Google, and get help from experts:
http://tracking.distilled.net/SHI

For getting statistics about the performance of your site, we recommend Google Analytics:
http://www.google.com/analytics/

And if you want a professional video for your site, our partner is an agency called Mindbug Studios:
http://www.mindbugstudios.com/?utm_source=bzcoachplan&utm_medium=cpc&utm_term=intro%2Bvideo&utm_content=textlink&utm_campaign=Business%2BCoach%2BPlan


We hope these resources will be of help to you in setting up your web strategy, and we wish you the best of luck.';

mail($to_email_address, $subject, $contents, $from);












?>
