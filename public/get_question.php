<?php 
	require_once('auth.php');
	require_once('config.php');
	$user_id = $_SESSION['user_id'];
	$sql= "select exam_id from a1_users where id ='".$user_id."'";
	$result = mysqli_query($dbConn, $sql);
	$row = mysqli_fetch_assoc($result);
	$questionID=[];
	$questions=[];
	$questionsName=[];
	$atags=[];
	$number=1;
	$response = array();
	if($_POST ['part'] == 1){
		$limit = $_POST['limit'];
		$number=$_POST['number'];
		$category_id = $_POST['category_id'];
		$sql1 = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
				. " FROM a1_question_bank a WHERE a.exam_id = '" .$row['exam_id'] . "' && isActive = 1 && category_id = '".$category_id."' ORDER BY rand() LIMIT " .$limit;  
	}
	else if($_POST ['part'] == 2){
		$getQuestionID1=$_POST['questionIds'];
		$limit = $_POST['limit'];
		$category_id = $_POST['category_id'];
		$number=$_POST['number'];
		$sql1 = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
				. " FROM a1_question_bank a WHERE a.exam_id = '" .$row['exam_id'] . "' && isActive = 1 && category_id = '".$category_id."' &&
				 question_id NOT IN ($getQuestionID1) ORDER BY rand() LIMIT " .$limit;  
	}
	else if($_POST ['part'] == 3){
		$getQuestionID2=$_POST['questionIds'];
		$limit = $_POST['limit'];
		$category_id = $_POST['category_id'];
		$number=$_POST['number'];
		$sql1 = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
				. " FROM a1_question_bank a WHERE a.exam_id = '" .$row['exam_id'] . "' && isActive = 1 && category_id = '".$category_id."' &&
				 question_id NOT IN ($getQuestionID2) ORDER BY rand() LIMIT " .$limit;  
	}
	else if($_POST ['part'] == 4){
		$limit = $_POST['limit'];
		$category_id = $_POST['category_id'];
		$number=$_POST['number'];
		$sql1 = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
				. " FROM a1_question_bank a WHERE isActive = 1 && category_id = '".$category_id."' ORDER BY rand() LIMIT " .$limit;   
	}
	else if($_POST ['part'] == 5){
		$getQuestionID4=$_POST['questionIds'];
		$limit = $_POST['limit'];
		$category_id = $_POST['category_id'];
		$number=$_POST['number'];
		$sql1 = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
				. " FROM a1_question_bank a WHERE isActive = 1 && category_id = '".$category_id."' &&
				 question_id NOT IN ($getQuestionID4) ORDER BY rand() LIMIT " .$limit;  
	}
		$result1 = mysqli_query($dbConn, $sql1);
		if (mysqli_num_rows($result1) > 0 ) {
							$count=0;
							while ($row = mysqli_fetch_array($result1)){
								$questionID[$count]=$row['question_id'];
								$questionsName[$count]=(int)$number;
								$atags[$count]='<a href="#'.$number.'" id="a'.$number.'">سوال '.$number.'</a>';
								$questions[$count] =  '<div class="form-group" style="color:black;margin-right:30px;">
									<label style="font-weight:600;font-size:1.1em;height:20px;" id="'.$number.'">'.$number."- ".$row['question'].'  
									</label><br><br>
									<input type="radio" value="'.$row['opt1'].'" name="'.$number.'">'." <label style='font-weight:normal;'>".$row['opt1'].' </label><br/><br/>
									<input type="radio" value="'.$row['opt2'].'" name="'.$number.'">'." <label style='font-weight:normal;'>".$row['opt2'].' </label><br/><br/>
									<input type="radio" value="'.$row['opt3'].'" name="'.$number.'">'." <label style='font-weight:normal;'>".$row['opt3'].' </label><br/><br/>
									<input type="radio" value="'.$row['opt4'].'" name="'.$number.'">'." <label style='font-weight:normal;'>".$row['opt4'].' </label><br/><br/>
									<input type="hidden" id="question_id'.$number.'" value="'.$row['question_id'].'">
									<input type="hidden" id="correct_answer'.$number.'" value="'.$row['correct_answer'].'">
									<input type="hidden" id="user_id" value="'.$_SESSION['user_id'].'">
									<input type="hidden" id="id'.$number.'">
								</div>';
								$number++;
								$count++;
							}
							
							$response['questions']=$questions;
							$response['questionsName']=$questionsName;
							$response['question_ids']=$questionID;
							$response['atags']=$atags;
							echo json_encode($response);
		}
		else
		{
				echo 'question does not exist';
		}
		mysqli_close($dbConn);
?>