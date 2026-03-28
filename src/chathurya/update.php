<?php

require 'connection.php';

$ousername = $_POST["name"];
$oNIC = $_POST["NIC"];
$oEmail = $_POST["email"];
$opassword = $_POST["password"];
$oaddress = $_POST["address"];

if (empty($ousername) || empty($oNIC) || empty($oEmail) || empty($oaddress)) {
    echo "all required";
} else {
    $q = "SELECT * FROM user WHERE NIC= $oNIC ";

    if ($resul = $con->query($q)) {
        $rows = $resul->num_rows;
        if ($rows == 1) {
            $data = $resul->fetch_assoc();
        } else {
            echo "invalid credentials";
        }
    }
    if ($_POST['submit'] == 'update') {
        # code...
        $sql = "UPDATE user set username= '$ousername', NIC= '$oNIC',email= '$oEmail', password= '$opassword',address= '$oaddress' WHERE NIC= '$oNIC'";

        if ($con->query($sql)) {
            echo "updated";
        } else {
            echo "not updated";
        }
    } else if ($_POST['submit'] == 'updatepic') {

        $imgPath = "resources/profile_img/" . uniqid() . $_FILES["img"]["name"];
        move_uploaded_file($_FILES["img"]["tmp_name"], $imgPath);

        $qsql = "UPDATE user SET img='$imgPath' WHERE NIC='$oNIC'";
        if ($con->query($qsql)) {
            echo "updated";
        } else {
            echo "not updated";
        }
    } else if ($_POST['submit'] == 'delete') {
        $dsql = "DELETE FROM user where NIC= '$oNIC'";
        if ($con->query($dsql)) {
            echo "deleted";
        } else {
            echo "not deleted";
        }
    }
}
