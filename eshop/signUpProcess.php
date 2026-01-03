<?php

require "connection.php";

$f=$_POST["f"];
$l=$_POST["l"];
$e=$_POST["e"];
$p=$_POST["p"];
$m=$_POST["m"];
$g=$_POST["g"];

if(empty($f)){
    echo "Please enter your First Name." ;
}

elseif(strlen($f>50)){
    echo "First Name must be less than 50 characters.";

}elsef(empty($l)){
    echo "Please enter your Last Name." 
}

elseif(strlen($l>50)){
    echo "Last Name must be less than 50 characters.";

}elseif(empty($e)){
    echo "Please enter your Email Address." 
}

elseif(strlen($e)>=100){
    echo "Email must be less than 100 characters.";

}elseif(!filter_var($e,FILTER_VALIDATE_EMAIL)){
    echo"Invalid Eamil Address"
}elseif(empty($p)){
    echo "Please enter your Password." 
}

elseif(strlen($p)<5 || strlen($p)>20){
    echo "Password length should be between 05 and 20";

}elseif(empty($m)){
    echo "Please enter your Mobile Number." 
}

elseif(strlen($m)!=10){
    echo "Mobile Number should contain 10 characters";

}elseif(!preg_match("/07[0,1,2,4,5,6,7,8][0-9]/",$m)){
    echo "Invaliid Mobile Number"
}else{
    $r=Database::search("SELECT * FROM `users`WHERE `email='".$e."'OR
    `mobile='".$m."'");
}

?>