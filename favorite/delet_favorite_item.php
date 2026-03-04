<?

include "../connect.php";
include "../functions.php";

$favid=filterRequest("favid");




deleteData("favorite","favorite_id= $favid" );

?>