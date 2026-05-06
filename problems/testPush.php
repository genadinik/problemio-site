<?php 
error_reporting(E_ALL);
ini_set('display_errors', 'On');
include "./iOSPush.php";

//iOSPushMarketingPlan ( "hi" , "C21999A251DD302C00A46D9FB272D5914DBAABE2E1B67BAC7D1E95AF6E3D4A57","name" , "id" , "topic_id" , "section name" , TRUE);

iOSPushMarketingPlan ( "COMMENT!" , "63484" , "Alex test" , "137" , "1" , "Notes and Discussion", TRUE);


echo "hi";
?>