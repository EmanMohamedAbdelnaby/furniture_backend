<?php
include "../connect.php";
include "../functions.php";

$username=filterRequest("username");
$email=filterRequest("email");
$password=filterRequest("password");
$phone=filterRequest("phone");
$verifiycode=rand(10000,99999);
$stmt=$con->prepare("SELECT*FROM users WHERE users_email =? OR users_phone=?");
$stmt->execute(array($email ,$phone));
$count=$stmt->rowCount();
if($count>0){
  printFailure();
}else{
   $data= array(
  "users_name" => $username ,
  "users_email" => $email ,
  "users_password" => $password ,
  "users_phone" => $phone ,
  "users_verifiycode" => $verifiycode ,
   );

   insertData("users",$data);
}


