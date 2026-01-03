<?php

session_start();
require "connection.php";

$recivers_email = $_SESSION["u"]["email"];
$senders_email = $_GET["email"];

$message_rs = Database::search("SELECT * FROM `message` WHERE `from`='".$senders_email."'
OR `to`='".$senders_email."'");

$message_num = $message_rs->num_rows;

for($x = 0;$x < $message_num;$x++){
    $message_data = $message_rs->fetch_assoc();

    if($message_datae["from"] == $recivers_email & $message_data["to"] == $senders_email){




    }else()


}


