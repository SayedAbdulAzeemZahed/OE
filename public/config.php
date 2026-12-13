<?php
$dbUser = "<DB_USER>";
$dbPass = "<DB_PASSWORD>";
$dbHost = "<DB_HOST>";
$dbDatabase = "<DB_DATABASE>";

$dbConn = mysqli_connect($dbHost,$dbUser,$dbPass,$dbDatabase);
mysqli_query($dbConn,"SET character _set_results=utf8");
mb_language('uni');
mb_internal_encoding('UTF-8');
mysqli_query($dbConn,"set names 'utf8'");
if(!$dbConn) {
    die ("Database not connected");
}
?>