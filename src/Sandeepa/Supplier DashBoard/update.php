<?php

require 'config.php';

$id = $_GET['updateid'];

$pname = $_POST['ProductName']; 
$uPrice=$_POST['UnitPrice'];
$stockAv=$_POST['StockAvailable'];
$status=$_POST['Status'];

$sql= "UPDATE inventory set ProductName = '$pname',UnitPrice = '$uPrice',StockAvailable = '$stockAv',Status = '$status' WHERE ProductID ='$id' ";
   
if($con->query($sql))
{
    header("location:SupplierDB.php");
}
else{
       echo "Error";
}

?>