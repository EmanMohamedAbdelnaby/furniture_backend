<?php
include "../connect.php";
include "../functions.php";

$email=filterRequest("email");
$verifiycode=rand(10000,99999);
$data=array(
    "users_verifiycode"=>$verifiycode
);
updateData("users",$data,"users_email= ' $email' ",);

?>