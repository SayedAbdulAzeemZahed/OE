<?php
 $now = time(); // Checking the time now when home page starts.
        if ($now > $_SESSION['expire']) {
            header("Location: logout.php");
        }
?>