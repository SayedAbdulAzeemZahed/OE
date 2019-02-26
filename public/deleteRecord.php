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
    $query = "DELETE FROM $tableName WHERE $columnName = '$id'";
    if (!$result = mysqli_query($dbConn, $query)) {
        exit(mysqli_error($dbConn));
    }
}
?>