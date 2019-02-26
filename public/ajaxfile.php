<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$subject_id = $_POST['subject_id'];
$exam_id =$_POST['exam_id'];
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
$sel = mysqli_query($dbConn,"select count(*) as allcount from a1_users WHERE subject_id=$subject_id AND exam_id=$exam_id");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

## Total number of record with filtering
$sel = mysqli_query($dbConn,"select count(*) as allcount from a1_users WHERE subject_id=$subject_id AND exam_id=$exam_id ".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$empQuery = "select * from a1_users WHERE subject_id=$subject_id AND exam_id=$exam_id AND 1 ".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($dbConn, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
   $data[] = array( 
      "name"=>$row['name'],
      "emailID"=>$row['emailID'],
      "inserted_timestamp"=>$row['inserted_timestamp'],
      "edit"=>"<button onclick=\"GetUserDetails(".$row['ID'].")\" class=\"btn btn-success\"><span class=\"glyphicon glyphicon-edit\"></span></button>",
      "delete"=>"<button onclick=\"DeleteRecord(".$row['ID'].")\" class=\"btn btn-danger\"><span class=\"glyphicon glyphicon-trash\"></span></button>",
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