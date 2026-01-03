<?php

require "connection.php";

require "Exception.php";
require "PHPMailer.php";
require "SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_POST("em"))){

    if(empty($_POST("em"))){
        echo "Please Enter your Email Address";
    }else{

        $email = $_POST["em"];

        $adminrs = Database::search("SELECT * FROM `admin` WHERE `email` = '".$email."'");

        $an = $adminrs->num_rows;

        if($an == 1){

            $code = uniqid();

            Database::iud("UPDATE `admin` SET `code` = '".$code."' WHERE `email` == '".$email."'");

            $mail = new PHPMailer;
            $mail->IsSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'dulajsenadeera@gmail.com'; 
            $mail->Password = '20040930'; 
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->setFrom('dulajsenadeera@gmail.com', 'eShop'); 
            $mail->addReplyTo('dulajsenadeera@gmail.com', 'eShop'); 
            $mail->addAddress($email); 
            $mail->isHTML(true);
            $mail->Subject = 'Admin Verification Code'; 
            $bodyContent = '<h1 style="color:red;"><b>Your verification code is : </b>'.$code.'</h1>'; 
            $mail->Body    = $bodyContent;

            if(!$mail->send()){
                echo "Decline email sending failed";
            }else{
                echo "success";
            }


        }else{
            echo "You are not a valid user";
        }

    }

    
}
?>
