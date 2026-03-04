<?php

include "../connect.php";
include "../functions.php";

$itemsid=filterRequest("itemsid");
$usersid=filterRequest("usersid");

$data=array(
    "favorite_itemsid"=> $itemsid,
    "favorite_usersid"=> $usersid
);

insertData("favorite",$data);


?>