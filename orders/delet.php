<?php
include "../connect.php";
include "../functions.php";

$id=filterRequest("id");
deleteData("orders","orders_id =$id AND orders_status =0");



?>