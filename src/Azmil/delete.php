<?php

require 'dbc.php';

$num=$_POST["num"];

$sql="DELETE FROM data3 WHERE num='$num'";

if($con->query($sql))
{
    echo "deleted";
}
else
{
   echo "error";
}



?>