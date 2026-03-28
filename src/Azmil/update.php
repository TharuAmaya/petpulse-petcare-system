<?php
require 'dbc.php';

$num=$_POST["num"];
$message=$_POST["offer"];

if(empty($num)||empty($message))
{
    echo "required";
}
else
{
    $sql="UPDATE data3 set message='$message' WHERE num='$num'";

    if($con->query($sql))
    {
        echo "updated";
    }
    else
    {
        "not updated";
    }
}

?>