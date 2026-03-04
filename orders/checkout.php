<?php


include "../connect.php";
include "../functions.php";

$usersid=filterRequest("usersid");
$addressid=filterRequest("addressid");
$pricedelivery=filterRequest("pricedelivery");
$ordersprice=filterRequest("ordersprice");
$couponid=0;
$paymentmethod=filterRequest("paymentmethod");
$totalprice=$ordersprice+$pricedelivery;

$data = array(
    "orders_usersid"=>$usersid,
    "orders_address"=>$addressid,
    "orders_pricedelivery"=>$pricedelivery,
    "orders_price"=>$ordersprice,
    "orders_coupon"=>$couponid,
    "orders_paymentmethod"=>$paymentmethod,
    "orders_totalprice"=>$totalprice
);

$count=insertData("orders",$data,false);

if($count>0){

$stmt=$con->prepare("SELECT MAX(orders_id) from orders ");
$stmt->execute();
$maxid=$stmt->fetchColumn();

$updatedata=array(
"cart_orders"=>$maxid
);

updateData("cart",$updatedata,"cart_usersid =$usersid AND cart_orders = 0 ");




//echo json_encode(array("status" => "success", "order_id" => $maxid));

//} else {
    // ❌ إرجاع فشل في حال لم يتم إدخال الطلب
    //echo json_encode(array("status" => "failure"));

}

?>