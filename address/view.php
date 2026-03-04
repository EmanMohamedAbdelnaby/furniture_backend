<?php
include "../connect.php";
include "../functions.php";

$usersid=filterRequest("usersid");


getAllData("address","address_usersid=$usersid");



?>