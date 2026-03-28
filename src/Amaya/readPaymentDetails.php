<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Records</title>
    <link rel="stylesheet" href="styles/styles.css">
    <style>
        .thcol th
        {
            font-size: 20px;
            color:#0D47A1;
            background-color:lightblue;
        }
        
        #tdstyle {
            padding: 10px;
            text-align: center; 
            background-color: #f9f9f9; 
            border: 1px solid #ccc; 
        }

        #tdstyle a {
            color: #0D47A1; 
            text-decoration: none; 
            font-weight: bold; 
            padding: 5px 10px;
            display: inline-block; 
            border-radius: 4px; 
            transition: background-color 0.3s ease; 
        }

        #tdstyle a:hover {
            background-color: #ADD8E6; 
            color: white; 
        }

    </style>
</head>
<body style="background-image: url('images/backgroundPDetails.jpg');">
<header>
    <ul class="menu">
        <li class="menu"><img src="images/pet-care-logo1.png" style="width: 45px; height: auto;" alt="Petpulse SL Logo"></li>
        <li class="menu"><a href="userHome.html">Home</a></li>
        <li class="menu"><a href="../Azmil/aboutus.php">About Us</a></li>
        <li class="menu"><a href="../Manusha/vetService.html">Veterinary</a></li>
        <li class="menu"><a href="../Azmil/petservice.php">Pet Care</a></li>
        <li class="menu" style="margin-left: -10px;"><a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
        <div class="account">
            <img src="images/Admin.jpg" width="40px" style="border-radius: 50%;">
            <p>WELCOME<br>Administrator</p>
            <input type="button" id="btn" value="Log out" onclick="window.location.href='home.html';">
        </div>
    </ul>
</header>

<h1 style="margin-right: 550px;">Payment Records</h1>
<hr style="color: #0D47A1; border: 4px solid #0D47A1;">

<?php

require 'config.php';

$sql="SELECT payment_id,name,email,amount,reason,transaction_id FROM payment";

$result =$con->query($sql);

if($result->num_rows>0)
{
    echo "<table border = '1' style='border-color: darkblue; border-style: solid;'>";
    echo"   <tr class='thcol'>
            <th>Payment ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Reason</th>
            <th>Transaction ID</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>";
    while($row = $result->fetch_assoc())
    {
        echo "<tr>";
        echo "<td id = 'tdstyle'>".$row["payment_id"]."</td>"."<td>".$row["name"]."</td>"."<td>".$row["email"]."</td>"."<td>".$row["amount"]."</td>"."<td>".$row["reason"]."</td>"."<td>".$row["transaction_id"]."</td>";
        echo "<td id = 'tdstyle'><a href='editPaymentDetails.php? pid=$row[payment_id] &name=$row[name] &email=$row[email] &amount=$row[amount] &reason=$row[reason] &transaction_id=$row[transaction_id] 'onclick=\"return confirm('Edit this payment record?');\"'>Edit</a></td>";
        echo "<td id = 'tdstyle'><a href='deletePaymentDetails.php? pid=$row[payment_id] 'onclick=\"return confirm('Confirm Delete?');\"'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}
else
{
    echo "No Rsults";
}

$con->close();

?>

<!--footer-->
<footer id="footer">
    <table id="footer-table">
        <tr>
            <td id="footer-logo">
                <img src="./images/footer-logo.png" alt="Pet Care Logo" style="width: 150px;"><br>
                <h4>All-in-One Pet Care Solution for Every Need</h4><br>
                <div id="social-icons">
                    <a href = "https://www.facebook.com/"><img src="images/fb-logo.jpg" alt="Facebook"></a>
                    <a href = "https://www.instagram.com/"><img src="images/insta-logo.png" alt="Instagram"></a>
                    <a href = "https://www.whatsapp.com/"><img src="images/whatsapp-logo.png" alt="Whatsapp"></a>
                </div>
            </td>

            <td id="footer-services">
                <h3>Services</h3>
                <p>Veterinary</p>
                <p>Pet Care</p>
                <p>Pet Products</p>
            </td>

            <td id="footer-contact">
                <h3>Contact Us</h3>
                <p>Address<br>Colombo 7, Sri Lanka</p>
                <p>Phone<br>012-907 3451<br>012-907 3465</p>
            </td>

            <td id="footer-menu">
                <h3>Main Menu</h3>
                <a href="../Azmil/aboutus.php">About Us</a><br>
                <a href="../Manusha/vetService.html">Veterinary</a><br>
                <a href="../Azmil/petservice.php">Pet Care</a><br>
                <a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a>
            </td>
        </tr>
    </table>
</footer>

</body>
</html>
