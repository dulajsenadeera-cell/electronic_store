<?php

session_start();

require"connection.php";

if(isset($_SESSION["u"])){

    $pageno;
    $email = $_SESSION["u"]["email"];

    ?>

<!DOCTYPE html>

<html>

<head>
    <title>eShop | My products</title>

    <meta charset="UTF-8">
    <meta name="viewport" content ="width=device-width, initial-scale=1"/>

    <link rel="icon" href=""/>
    <link rel="stylesheet" href="bootstrap.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css"/>
</head>

<body>



<?php

if(isset($_GET["page"])){

    $pageno=$_GET["page"];
}else{

    $pageno=1;
}

$product_rs=Database::search("SELECT * FROM `product` WHERE `user_email`='".email."'");
$product_num=$produt

?>
</body>


</html>

<?php


}else{

    ?>

    <script>
        alert("Please Sign In first.");
        window.location="index.php";
    </script>
    
    <?php
}

?>