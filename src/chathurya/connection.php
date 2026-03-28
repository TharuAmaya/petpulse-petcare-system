<?php

$con= new mysqli("localHost","root","","petcarejc");

if($con->connect_error)
{
    die("connection failed". $con->connect_error);
}
// else{
//     echo "connection success";
// } 




?>