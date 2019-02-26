<?php
//Including Database configuration file.
require_once('auth.php');
require_once('adminRule.php');
require_once ('config.php');
 
//Getting value of "search" variable from "script.js".
 
if (isset($_POST['search'])) {
 
//Search box value assigning to $Name variable.
 
   $Name = $_POST['search'];
 
//Search query.
 
   $Query = "SELECT name,exam_id FROM a1_exam WHERE name LIKE '%$Name%' LIMIT 5";
 
//Query execution
 
   $ExecQuery = MySQLi_query($dbConn, $Query);
 
//Creating unordered list to display result.
 
   echo '
 
<ul class="list-group">
 
   ';
 
   //Fetching result from database.
 
   while ($Result = MySQLi_fetch_array($ExecQuery)) {
 
       ?>
 
   <!-- Creating unordered list items.
 
        Calling javascript function named as "fill" found in "script.js" file.
 
        By passing fetched result as parameter. -->
 
   <li class="list-group-item list-group-item-action" style="width:400px;cursor:pointer" onclick='fill("<?php echo $Result['name'];?>","<?php echo $Result['exam_id'];?>")'>

   <a>
 
   <!-- Assigning searched result in "Search box" in "search.php" file. -->
 
       <?php echo $Result['name']; ?>
 
   </li></a>
 
   <!-- Below php code is just for closing parenthesis. Don't be confused. -->
 
   <?php
 
}}

?>
</ul>