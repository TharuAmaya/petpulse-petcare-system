<?php

$con = new mysqli("localhost","root","","inventoryms");

if($con->connect_error)
{
    die("Connection Failed" .$con->connect_error);
}
?>