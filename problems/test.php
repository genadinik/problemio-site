 <?php


    $message = array(
        "aps" => array(
            "alert" => $comment
        ),
        "custom_control" => array(
            "type" => "topic_comment",
            "object" => array(
                "topic_id" => "1",
                "topic_section" => "2",
                "plan_id" => "3" ,
                "user_id" => "4"
            )
        )
    );

    echo json_encode($message);

//print_r($message);
?>

