<?php
include_once"../core/config.php";
include_once"../core/functions.php";
// Destroy admin session
unset($_SESSION['admin']); // or session_destroy();

      setcookie('isadmin',$email,time()- 86400*30,'/');


// Redirect to login page
redirect("");

exit();
?>
