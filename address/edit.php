<?php
include "../connect.php";
include "../functions.php";

$table="address";
$addressid      =filterRequest("addressid");
$addressname    =filterRequest("addressname");
$city           =filterRequest("city");
$street         =filterRequest("street");
$lat            =filterRequest("lat");
$long           =filterRequest("long");
$phone          =filterRequest("phone");

$data=array(
"address_name"    =>$addressname,
"address_city"    => $city,
"address_street"  => $street,
"address_lat"     => $lat,
"address_long"    => $long,
"users_phone"     =>$phone
);

updateData($table,$data,"address_id= $addressid ");



?>