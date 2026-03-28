<?php

require 'config.php';

$pname = $_POST["ProductName"];
$uPrice = $_POST["UnitPrice"];
$stockAv = $_POST["StockAvailable"];
$status = $_POST["Status"];

$sql= "INSERT INTO inventory VALUES('','$pname','$uPrice','$stockAv','$status')";

if($con->query($sql))
{
    header("location:SupplierDB.php");
}
else{
    echo "Error".$con->error;
}

$con->close();

?>