<?php 
	require_once('auth.php');
	require_once('config.php');
	$user_id = $_SESSION['user_id'];
	$sql= "select exam_id from a1_users where id ='".$user_id."'";
	$result = mysqli_query($dbConn, $sql);
	$row = mysqli_fetch_assoc($result);
	$response = array();
        //$sql1="select ua.question_id from a1_user_answers ua  where ua.user_id='".$user_id."'";
        
		$sql1 = "SELECT a.*  FROM a1_question_bank a WHERE a.exam_id = '" .$row['exam_id'] . "' && isActive = 1  &&
        		 question_id NOT IN (select ua.question_id from a1_user_answers ua  where ua.user_id='".$user_id."'  )  "; 
       // $sql1="select ua.question_id from a1_user_answers ua  where ua.user_id='".$user_id."' "; 
	  
    $result1 = mysqli_query($dbConn, $sql1);
   // mysql_result($result, 0);
    
    echo json_encode(mysqli_num_rows($result1));
	// if (mysqli_num_rows($result1) > 0 ) {
	// 					$count=0;
	// 					while ($row = mysqli_fetch_array($result1)){
	// 						$questionID[$count]=$row['question_id'];
							
	// 						$count++;
	// 					}
						
						
	// 					$response['question_ids']=$questionID;
						
	// 					echo json_encode($response);
	// }
	// else
	// {
	// 		echo 'question does not exist';
	// }
	mysqli_close($dbConn);
?>