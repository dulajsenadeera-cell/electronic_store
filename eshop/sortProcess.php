<?php

session_start();
$user = $_SESSION["u"];

require "connection.php";


$search = $_POST["s"];
$time = $_POST["t"];
$qty = $_POST["q"];
$condition = $_POST["c"];

$query ="SELECT * FROM `product` WHERE `user_email`='".$user["email"]."'";

if(!empty($search)){
    $query.= " AND `title` LIKE '%".$search."%'";
}elseif($time == 1){

    $query.= "ORDER BY `datetime_added` DESC";

}elseif($time == 2){

    $query.= "ORDER BY `datetime_added` ASC";

}elseif($qty == 1){

    $query.= "ORDER BY `qty` DESC";

}elseif($qty == 2){

    $query.= "ORDER BY `qty` ASC";

}elseif($condition == 1){

    $query.= "AND `condition_id`='1'";

}elseif($condition == 2){

    $query.= "AND `condition_id`='2'";

}




?>