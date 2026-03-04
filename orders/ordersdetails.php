<?php

include "../connect.php";
include "../functions.php";

$id=filterRequest("id");

getAllData("orderdetailsview","cart_orders = $id");

?>