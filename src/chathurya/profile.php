<?php

include "connection.php";
session_start();

?>

<!DOCTYPE html>
<html>

<head>

    <title>petpulse.sl</title>
    <link rel="stylesheet" href="profile.css">
</head>

<body class="bodyprofile">

    <?php
    include "header.php";
    ?>

    <?php

    if (isset($_SESSION['userdetails'])) {

        $unic = $_SESSION['userdetails'];
        $stmt = $con->prepare("SELECT * FROM user WHERE NIC = ? AND password = ?");
        $stmt->bind_param("ss", $unic["NIC"], $unic["password"]);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
        } else {
            echo "invalid credentials";
        }

        $con->close();

    ?>



        <a href="../Manusha/userAppointment.php"><div id="AD">MAKE AN APPOINTMENT</div></a>
        <form action="update.php" method="post" enctype="multipart/form-data">
            <div class="page">
                <div class="card">
                    <?php

                    $profilepic = "images/blank.png";
                    if (isset($user["img"]) && !empty($user["img"])) {
                        $profilepic = $user["img"];
                    }

                    ?>
                    <img src="<?php echo $profilepic ?>" alt="John" style="width:100%">

                    <input type="file" name="img" class="form-control">
                    <p><button id="updatepic" style="background-color:aqua" type="submit" name="submit" value="updatepic"> Update profile picture</button></p>
                    <p><button type="submit" id="update" name="submit" value="update">Update profile</button></p>
                    <p><button id="delete" type="submit" name="submit" value="delete">Delete profile</button></p>


                </div>
                <div class="info-card">
                    <h2>Personal Information</h2>
                    <div class="info-item">
                        <span class="label">Full Name:</span>
                        <input type="text" class="value" value="<?php echo $user['userName'] ?> " name="name">
                    </div>
                    <div class="info-item">
                        <span class="label">Email:</span>
                        <input type="text" class="value" value="<?php echo $user['email'] ?>" name="email">
                    </div>
                    <div class="info-item">
                        <span class="label">NIC:</span>
                        <input type="text" class="value" value="<?php echo $user['NIC'] ?>" name="NIC" readonly>
                    </div>
                    <div class="info-item">
                        <span class="label">Address:</span>
                        <input type="text" class="value" value="<?php echo $user['address'] ?>" name="address">
                    </div>
                    <div class="info-item">
                        <span class="label">password:</span>
                        <input type="password" class="value" value="<?php echo $user['password'] ?>" name="password">
                    </div>
                </div>
            </div>
        </form>

    <?php


    } else {
        echo "invalid user";
    }
    ?>

</body>

<?php

include "footer.php";
?>

</html>