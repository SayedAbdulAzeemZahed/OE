<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$subject_id = $_POST['subject_id'];
$exam_id = $_POST['exam_id'];
## Read value
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value']; // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
   $searchQuery = " and (name like '%".$searchValue."%' or 
        emailID like '%".$searchValue."%')";
}

## Total number of records without filtering
$sel = mysqli_query($dbConn,"select count(distinct r.id) as allcount,u.name,u.emailID From a1_users as u,a1_users_result as r WHERE u.id = r.user_id AND r.subject = (select s.subject from a1_subjects s where s.subject_id = $subject_id) AND u.exam_id = $exam_id");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

## Total number of record with filtering
$sel = mysqli_query($dbConn,"select count(distinct r.id) as allcount,u.name,u.emailID From a1_users as u,a1_users_result as r WHERE u.id = r.user_id AND r.subject = (select s.subject from a1_subjects s where s.subject_id = $subject_id) AND u.exam_id = $exam_id AND 1" .$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$empQuery = "SELECT u.name,u.emailID,u.subject_id,r.inserted_timestamp,r.score,r.scoreDes,r.id,r.quiz_id From a1_users as u,a1_users_result as r WHERE u.id=r.user_id AND r.subject =(select s.subject from a1_subjects s where s.subject_id = $subject_id) AND u.exam_id=$exam_id AND 1 ".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($dbConn, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
   $data[] = array( 
      "name"=>$row['name'],
      "emailID"=>$row['emailID'],
      "inserted_timestamp"=>$row['inserted_timestamp'],
      "score"=>$row['score'],
      "scoreDes"=>'<td>'.($row['scoreDes']==0?'<a onclick="SetDesQuestions('.$row['id'].','.$row['subject_id'].','.$exam_id.')" data-toggle="modal"  class="btn" style="background-color:#4DB6AC;color:white;">ندارد</a>':$row['scoreDes']) .'</td>',
      "total"=>$row['score']+$row['scoreDes'],
      "view"=>'<a href="answersPage.php?quiz_id='.$row['quiz_id'].'&exam_id='.$exam_id.'" data-toggle="modal"class="btn" style="background-color:#4DB6AC;color:white;"><span class="glyphicon glyphicon-eye-open"></span></a>',
   );
}

## Response
$response = array(
  "draw" => intval($draw),
  "iTotalRecords" => $totalRecordwithFilter,
  "iTotalDisplayRecords" => $totalRecords,
  "aaData" => $data
);

echo json_encode($response);