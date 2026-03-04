<?php

include "../connect.php";
include "../functions.php";

 
 $email=filterRequest("email");
 $vrifiycode=filterRequest("vrifiycode");
 $stmt= $con->prepare("SELECT *FROM users WHERE users_email='$email' AND users_verifiycode='$vrifiycode'");

 $stmt->execute();
 $count=$stmt->rowCount();
 result($count);



?>