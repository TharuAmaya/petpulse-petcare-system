<?php

require'config.php'

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    //inster into database
    $sql = "INSERT INTO messages values ('$name' , '$phone' , '$email' , '$message')";

    if($con->query($sql)) {
        echo "Insert successful";
        header("Location:test.php");
    }
    else {
        echo "Eror".$con->error;
    }
}
    $con->close();
?>