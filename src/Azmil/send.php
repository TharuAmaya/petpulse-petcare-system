<?php

require 'dbc.php';

$no=$_POST["num"];
$offer=$_POST["offer"];

$sql="INSERT INTO data3 VALUES ('','$offer')";

if($con->query($sql))
{
    echo "insert sucessful";
}

else
{
    echo "error".$con->error;
}
$con->close();

?>