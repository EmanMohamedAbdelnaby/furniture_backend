<?php

include "../connect.php";
include "../functions.php";

$addressid=filterRequest("addressid");


deleteData("address","address_id= $addressid" );


?>