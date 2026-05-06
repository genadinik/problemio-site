<?php
error_reporting(E_ALL);
//ini_set('display_errors', 'On');
include "../urbanairship/urbanairship.php";





// FOR MARKETING APP WHEN A COMMENT IS MADE ON A MARKETING PLAN
function iOSPushMarketingPlan ( $comment, $user_id , $plan_name , $plan_id , $topic_id , $section_name, $isDevelop)
{
	echo "hey";
	$PRODUCTION_APP_MASTER_SECRET = 'NJN6wlQpSguqa48yeGjA7A';
	$PRODUCTION_APP_KEY = 'HOUce7g4T3OmpoXd52IxCA';

	$DEVELOP_APP_MASTER_SECRET = 'BRxrvwj8RYSAz6wkzRotBg';
	$DEVELOP_APP_KEY = 'rH_SyFEcSWiVQJMhYm3uyA';

	// Create Airship object

	if($isDevelop){
		$airship = new Airship($DEVELOP_APP_KEY, $DEVELOP_APP_MASTER_SECRET);
		echo "using develop";
	}else{
		$airship = new Airship($PRODUCTION_APP_KEY, $PRODUCTION_APP_MASTER_SECRET);
		echo "using production";
	}




	// Test push

	$userIDs = array($user_id);

    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "topic_comment",
            "object" => array(
                "topic_id" => $topic_id,
                "topic_section" => $section_name,
                "plan_id" => $plan_id ,
                "user_id" => $user_id

            )
        )
    );

	// TOOD: possibly need to do echo json_encode($message);

	$airship->push($message, NULL, $userIDs , null);
}


function iOSPushNotification( $comment , $user_id )
{
									error_log ( "PUSH.......user id: ".$user_id);
									error_log ( "PUSH.......comment: ".$comment);


$APP_MASTER_SECRET = 'dN4nYghlSe2NIP6he9hawg';
//$APP_KEY = 'J5BYKJZbRb6zhTZsbTFaGw';

$APP_KEY = 'If4ASRUaTVetyxZrBuiSaQ';



//$TEST_DEVICE_TOKEN = 'EFB7038B52195786093710AEC300E01F65DB04768834B5F236071258D5DB2931';



// Create Airship object
$airship = new Airship($APP_KEY, $APP_MASTER_SECRET);

// Test push
//$devices = array($TEST_DEVICE_TOKEN);
$userIDs = array($user_id);
$message = array('aps'=>array('alert'=>$comment));
$airship->push($message, null, $userIDs, null);

}


// FOR MARKETING APP WHEN A COMMENT IS MADE ON A MARKETING PLAN
function iOSPushIdeaPlan ( $comment, $user_id , $plan_name , $plan_id , $topic_id , $section_name, $isDevelop)
{
	$PRODUCTION_APP_MASTER_SECRET = 'H3YDYmtzR9CzqvhYSY1WUA';
	$PRODUCTION_APP_KEY = 'tBBWkNYWRIG57pLGXv3-Lw';

	$DEVELOP_APP_MASTER_SECRET = '3jNOHqM6RO-xaJsU5Dpl-w';
	$DEVELOP_APP_KEY = 'h6zqk0-YTCCSc5sospaFwg';

	// Create Airship object

	if($isDevelop){
		$airship = new Airship($DEVELOP_APP_KEY, $DEVELOP_APP_MASTER_SECRET);
		echo "using develop";
	}else{
		$airship = new Airship($PRODUCTION_APP_KEY, $PRODUCTION_APP_MASTER_SECRET);
		echo "using production";
	}




	// Test push

	$userIDs = array($user_id);

    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "topic_comment",
            "object" => array(
                "topic_id" => $topic_id,
                "topic_section" => $section_name,
                "plan_id" => $plan_id
            )
        )
    );

	$airship->push($message, NULL, $userIDs , null);
}

//iOSPushNotification( $comment , $user_id );






function iOSPushIdeasQuestionComment ( $comment , $question , $question_id , $asker_id , $isDevelop)
{
	$PRODUCTION_APP_MASTER_SECRET = 'H3YDYmtzR9CzqvhYSY1WUA';
	$PRODUCTION_APP_KEY = 'tBBWkNYWRIG57pLGXv3-Lw';

	$DEVELOP_APP_MASTER_SECRET = '3jNOHqM6RO-xaJsU5Dpl-w';
	$DEVELOP_APP_KEY = 'h6zqk0-YTCCSc5sospaFwg';


	if($isDevelop){
		$airship = new Airship($DEVELOP_APP_KEY, $DEVELOP_APP_MASTER_SECRET);
		echo "using develop";
	}else{
		$airship = new Airship($PRODUCTION_APP_KEY, $PRODUCTION_APP_MASTER_SECRET);
		echo "using production";
	}

    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "question_comment",
            "object" => array(
                "user_id" => $asker_id,
                "question" => $qustion,
                "question_id" => $question_id
            )
        )
    );

	$userIDs = array($asker_id);


    $airship->push($message, NULL, $userIDs , null);
}



function iOSPushMarketingQuestionComment ( $comment , $question , $question_id , $asker_id , $isDevelop )
{
	$PRODUCTION_APP_MASTER_SECRET = 'NJN6wlQpSguqa48yeGjA7A';
	$PRODUCTION_APP_KEY = 'HOUce7g4T3OmpoXd52IxCA';

	$DEVELOP_APP_MASTER_SECRET = 'BRxrvwj8RYSAz6wkzRotBg';
	$DEVELOP_APP_KEY = 'rH_SyFEcSWiVQJMhYm3uyA';

	if($isDevelop){
		$airship = new Airship($DEVELOP_APP_KEY, $DEVELOP_APP_MASTER_SECRET);
		echo "using develop";
	}else{
		$airship = new Airship($PRODUCTION_APP_KEY, $PRODUCTION_APP_MASTER_SECRET);
		echo "using production";
	}


    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "question_comment",
            "object" => array(
                "user_id" => $asker_id,
                "question" => $qustion,
                "question_id" => $question_id
            )
        )
    );

    $userIDs = array($asker_id);


    $airship->push($message, NULL, $userIDs , null);
}

function iOSPushBusinessPlanQuestionComment ( $commeent , $question , $question_id , $asker_id , $isDevelop)
{
	$APP_MASTER_SECRET = 'dN4nYghlSe2NIP6he9hawg';
	$APP_KEY = 'If4ASRUaTVetyxZrBuiSaQ';

	if($isDevelop){
		$airship = new Airship($DEVELOP_APP_KEY, $DEVELOP_APP_MASTER_SECRET);
		echo "using develop";
	}else{
		$airship = new Airship($PRODUCTION_APP_KEY, $PRODUCTION_APP_MASTER_SECRET);
		echo "using production";
	}


    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "question_comment",
            "object" => array(
                "user_id" => $asker_id,
                "question" => $qustion,
                "question_id" => $question_id
            )
        )
    );

	$userIDs = array($asker_id);


    $airship->push($message, NULL, $userIDs , null);

}
