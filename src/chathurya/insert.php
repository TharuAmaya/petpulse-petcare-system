<?php

require 'connection.php';

// session_start();

if(isset($_POST['register']))

{
// $oownerId= $_POST["ownerId"];
$ousername= $_POST["Username"];
$oNIC= $_POST["NIC"];
$oEmail= $_POST["Email"];
$opassword= $_POST["Password"];
$oconfirmPassword= $_POST["ConfirmPassword"];
$oaddress= $_POST["address"];
// $oimg= $_POST["img"];

if(strlen($ousername) > 45){
    echo "Last Name must have less than 45 characters.";
}else if(empty($oEmail)){
    echo "Please enter your Email Address.";
}else if(strlen($oEmail) > 100){
    echo "Email must have less than 100 characters.";
}else if(!filter_var($oEmail,FILTER_VALIDATE_EMAIL)){
    echo "Invalid Email Address";
}else if(empty($opassword)){
    echo "Please enter your Password.";
}else if(strlen($opassword)<5 || strlen($opassword)>20){
    echo "Password length must be between 5 - 20 characters.";
}
else if(!($opassword == $oconfirmPassword))
{
    echo "incorrect password entered!";
}
else
{

$sql = "INSERT INTO user VALUES('$ousername', '$oNIC', '$oEmail', '$opassword', '$oaddress' ,'')";

if($con->query($sql))
{

    echo "register successful";   
}
else
{
    echo "error";
    //. $con->error
}
}

$con->close();

}


 ?> 
