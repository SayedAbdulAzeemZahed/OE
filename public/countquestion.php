<?php 
	require_once('auth.php');
	require_once('config.php');
	$user_id = $_SESSION['user_id'];
	$sql= "select exam_id from a1_users where id ='".$user_id."'";
	$result = mysqli_query($dbConn, $sql);
	$row = mysqli_fetch_assoc($result);
	$response = array(); 
		$sql1 = "SELECT a.*  FROM a1_question_bank a WHERE a.exam_id = '" .$row['exam_id'] . "' && isActive = 1  "; 
    $result1 = mysqli_query($dbConn, $sql1);
    echo json_encode(mysqli_num_rows($result1));
	mysqli_close($dbConn);
?>