<?php
include "../connect.php";

include "../functions.php";


$email=filterRequest("email");
$password=filterRequest("password");
getData("users","users_email = ? AND users_password= ?",array($email,$password));


