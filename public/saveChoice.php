<?php
require_once('auth.php');
require_once ('config.php');
if($_POST["id"] != ''){
	//update
	$sql="UPDATE a1_user_answers SET user_id = '".$_POST["user_id"]."', quiz_id = '".$_POST["quiz_id"]."', question_id ='".$_POST["question_id"]."', user_answer='".$_POST["user_answer"]."', correct_answer='".$_POST["correct_answer"]."' WHERE id = '".$_POST["id"]."'";
	mysqli_query($dbConn,$sql);
	mysqli_close($dbConn);
	}else{
	//insert
	$sql = "INSERT INTO a1_user_answers (user_id, quiz_id, question_id, user_answer, correct_answer) VALUES(".$_POST["user_id"] ."," .$_POST["quiz_id"]."," .$_POST["question_id"].",'".$_POST["user_answer"] . "','" .$_POST["correct_answer"] ."')";
	mysqli_query($dbConn,$sql);
	echo mysqli_insert_id($dbConn);
	mysqli_close($dbConn);
	}
?>