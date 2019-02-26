<?php
require_once('auth.php');
require_once('adminRule.php');
require_once ('config.php');

if (isset($_POST['department_id']) && !isset($_POST['deputy_id'])) {
	if($_POST['department_id']==0){
		$qry = "select * from a1_deputies order by deputy_id";
	}else{
		$qry = "select * from a1_deputies where department_id=".mysqli_real_escape_string($dbConn,$_POST['department_id'])." order by deputy_id";
	}
	$res = mysqli_query($dbConn, $qry);
		if(mysqli_num_rows($res) > 0) {
			echo '<option value="">یک ریاست را انتخاب کنید</option>';
			while($row = mysqli_fetch_object($res)) {
				echo '<option value="'. $row->deputy_id .'">'. $row->name .'</option>';
			}
			echo '<option value="0">ریاست وجود ندارد</option>';
		} else {
		echo '<option value="0">ریاست وجود ندارد</option>';
		}
	mysqli_close($dbConn);
		
} else if(isset($_POST['deputy_id']) || isset($_POST['department_id'])) {
	if($_POST['deputy_id'] == 0 && $_POST['department_id'] == 0){
		$qry = "select * from a1_subjects where deputy_id =0 && department_id = 0 order by subject_id";
	}
	else if($_POST['deputy_id'] == 0 && $_POST['department_id'] != 0){
		$qry = "select * from a1_subjects where department_id=".mysqli_real_escape_string($dbConn,$_POST['department_id'])." && deputy_id=0 order by subject_id";	
	}else if($_POST['deputy_id'] != 0 && $_POST['department_id'] != 0){
		$qry = "select * from a1_subjects where department_id=".mysqli_real_escape_string($dbConn,$_POST['department_id'])." && deputy_id=".mysqli_real_escape_string($dbConn,$_POST['deputy_id'])." order by subject_id";
	}
	else{
		$qry = "select * from a1_subjects where deputy_id=".mysqli_real_escape_string($dbConn,$_POST['deputy_id'])." && department_id=0 order by subject_id";		
	}  
	$res = mysqli_query($dbConn, $qry);
		if(mysqli_num_rows($res) > 0) {
			echo '<option value="">یک بست را انتخاب کنید</option>';
			while($row = mysqli_fetch_object($res)) {
				echo '<option value="'.$row->subject_id.'">'.$row->subject.'</option>';
			}
		} else {
			echo '<option value="">بست موجود نیست</option>';
		}
	mysqli_close($dbConn);
} 
?>