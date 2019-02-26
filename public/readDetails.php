<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once ('config.php');
 
	// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
    $id = $_POST['id'];
	$tableName = $_POST['table'];
	$columnName = $_POST['column'];
 
    // Get Details
    $query = "SELECT * FROM $tableName WHERE $columnName = '$id'";
    if (!$result = mysqli_query($dbConn, $query)) {
        exit(mysqli_error($dbConn));
    }
    $response = array();
    if(mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $response = $row;
        }
    }
    else
    {
        $response['status'] = 200;
        $response['message'] = "Data not found!";
    }
    // display JSON data
    echo json_encode($response);
}