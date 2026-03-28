<?php

$con=new mysqli("localhost","root","","appointment");

if($con->connect_error){
    die("Connection faild".$con->connect_error);


}

?>