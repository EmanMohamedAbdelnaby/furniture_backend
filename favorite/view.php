<?php
include "../connect.php";
include "../functions.php";

$id=filterRequest("id");


getAllData("myfavorite","favorite_usersid=?",array($id));


?>