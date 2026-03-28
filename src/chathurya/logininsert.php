<?php

require 'connection.php';

session_start();

if (isset($_POST['submit'])) {
    // $oownerId= $_POST["ownerId"];
    $oNIC = $_POST["NIC"];
    $opassword = $_POST["Password"];

    if (empty($oNIC)) {
        echo ("please enter a valid NIC");
    } else if (empty($opassword)) {
        echo ("incorrect password");
    } else if (strlen($opassword) < 8) {
        echo ("incorrect password");
    } else {

        // $q = "SELECT * FROM user WHERE NIC= $oNIC AND password= $opassword";

        // if ($resul = $con->query($q)) {
        $stmt = $con->prepare("SELECT * FROM user WHERE NIC = ? AND password = ?");
        $stmt->bind_param("ss", $oNIC, $opassword);
        $stmt->execute();
        $resul = $stmt->get_result();

        $rows = $resul->num_rows;
        // echo $rows;
        if ($rows == 1) {
            $user = $resul->fetch_assoc();
            $_SESSION['userdetails'] = $user;
            // echo "ok";
            header('Location: profile.php');
        } else {
            echo "invalid credentials";
        }
    }
    $con->close();
}
