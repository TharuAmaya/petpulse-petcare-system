<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Payment Form</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
        }

        .form-group label {
            display: inline-block;
            vertical-align: middle; 
        }

        .form-group button {
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
    </style>

    <link rel="stylesheet" href="styles/styles.css">
    <script type="text/javascript" src="js/myScript.js"></script>

    <script>

    function confirmUpdate() {
				// Get form elements
				let id = document.getElementById('pid').value;
                let name = document.getElementById('name').value;
                let email = document.getElementById('email').value;
                let amount = document.getElementById('amount').value;
                let reason = document.getElementById('reason').value;
                let tid = document.getElementById('transaction_id').value;

				// Check if all inputs are filled
				if (id !== "" && name !== "" && email !== "" && amount !== "" && reason !== "" && tid !== "") {
					alert("Are you sure you want to update?");
				} else {
					alert("Please fill in all the inputs.");
				}
			}
    </script>

</head>
<body style="background-image: url('images/backgroundPayment.jpg');">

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

<center>
    <img src="images/pet-care-logo1.png" class="logo" width="200px" height="200px">
    <h1>Payment</h1>
    <h3>Edit Payment Details</h3>       
</center>

<hr style="color: #0D47A1; border: 4px solid #0D47A1;">

<!--Refereces:https://www.w3schools.com/tags/att_form_enctype.asp-->
<form action="updatePaymentDetails.php" method="post">

    <div class="form-group">
        <label for="pid">Payment ID:</label>
        <input type="text" id="pid" name="pid" placeholder="Enter Payment ID" required>
    </div>

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
        <label for="amount">Amount (in Rs):</label>
        <input type="number" id="amount" name="amount" placeholder="Enter amount" min="1" step="1" required>
    </div>

    <div class="form-group">
        <label for="reason">Reason:</label>
        <textarea id="reason" name="reason" rows="4" required></textarea>
    </div>

    <div class="form-group">
        <label for="transaction_id">Tansaction Id:</label>
        <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter transaction ID No" required>
    </div>

    <div class="form-group">
        <button type="submit" name="btnUpdate" onclick="confirmUpdate()">Update</button>
        <button type="reset" name="btnReset">Reset</button>
    </div>

</form>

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
